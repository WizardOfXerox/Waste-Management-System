<?php

require_once "../Config/connDB.php";
$conn = $connDB->getConn();

function redirectReturn($message)
{
    header("Location: ../View/superAdmin.php?msg=" . urlencode($message));
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirectReturn("returnError");
}

$borrowID = filter_input(INPUT_POST, "BorrowID", FILTER_VALIDATE_INT);

if (!$borrowID || $borrowID < 1) {
    redirectReturn("returnError");
}

try {
    $conn->beginTransaction();

    // Lock the loan row so it can't be returned twice concurrently.
    $stmt = $conn->prepare("
        SELECT AccessionNo, DateReturned
        FROM tblBookLoans
        WHERE BorrowID = ?
        FOR UPDATE
    ");
    $stmt->execute([$borrowID]);
    $loan = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$loan) {
        $conn->rollBack();
        redirectReturn("returnError");
    }

    if ($loan["DateReturned"] !== null) {
        $conn->rollBack();
        redirectReturn("returnAlreadyReturned");
    }

    $stmt = $conn->prepare("
        UPDATE tblBookLoans
        SET DateReturned = CURRENT_DATE,
            Status = 'returned'
        WHERE BorrowID = ?
          AND DateReturned IS NULL
    ");
    $stmt->execute([$borrowID]);

    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException("Loan could not be marked as returned.");
    }

    $stmt = $conn->prepare("
        UPDATE tblBooks
        SET Remarks = 'Available'
        WHERE AccessionNo = ?
    ");
    $stmt->execute([$loan["AccessionNo"]]);

    $conn->commit();
    redirectReturn("returnSuccess");

} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    error_log($e->getMessage());
    redirectReturn("returnError");
}

?>