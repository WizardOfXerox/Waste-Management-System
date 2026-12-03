<?php

require_once "../Config/connDB.php";

$conn = $connDB->getConn();

function redirectBorrow($message)
{
    header("Location: ../View/superAdmin.php?msg=" . urlencode($message));
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirectBorrow("borrowError");
}

$membershipID = trim($_POST["membershipID"] ?? "");
$accessionNo = trim($_POST["accessionNo"] ?? "");

try {
    $conn->beginTransaction();

    // Lock this book row so two requests can't borrow it simultaneously.
    $stmt = $conn->prepare("
        SELECT Remarks
        FROM tblBooks
        WHERE AccessionNo = ?
        FOR UPDATE
    ");
    $stmt->execute([$accessionNo]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$book) {
        $conn->rollBack();
        redirectBorrow("error");
    }

    if ($book["Remarks"] !== "Available") {
        $conn->rollBack();
        redirectBorrow("borrowFailUnavailable");
    }

    // Count this member's active loans.
    $stmt = $conn->prepare("
        SELECT COUNT(*)
        FROM tblBookLoans
        WHERE MembershipID = ?
          AND DateReturned IS NULL
    ");
    $stmt->execute([$membershipID]);
    $activeLoanCount = (int) $stmt->fetchColumn();

    if ($activeLoanCount >= 3) {
        $conn->rollBack();
        redirectBorrow("borrowFail2");
    }

    // Prevent the member from borrowing this same copy again while it is on loan.
    $stmt = $conn->prepare("
        SELECT COUNT(*)
        FROM tblBookLoans
        WHERE MembershipID = ?
          AND AccessionNo = ?
          AND DateReturned IS NULL
    ");
    $stmt->execute([$membershipID, $accessionNo]);

    if ((int) $stmt->fetchColumn() > 0) {
        $conn->rollBack();
        redirectBorrow("borrowFail1");
    }

    $stmt = $conn->prepare("
        INSERT INTO tblBookLoans
            (AccessionNo, MembershipID, DateBorrowed, DueDate, Status)
        VALUES
            (?, ?, CURRENT_DATE, DATE_ADD(CURRENT_DATE, INTERVAL 7 DAY), 'borrowed')
    ");
    $stmt->execute([$accessionNo, $membershipID]);

    $stmt = $conn->prepare("
        UPDATE tblBooks
        SET Remarks = 'Borrowed'
        WHERE AccessionNo = ?
          AND Remarks = 'Available'
    ");
    $stmt->execute([$accessionNo]);

    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException("Book availability changed during checkout.");
    }

    $conn->commit();
    redirectBorrow("borrowSuccess");

} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log($e->getMessage());
    redirectBorrow("borrowError");
}
