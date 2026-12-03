<?php

require_once "../Config/connDB.php";

$conn = $connDB->getConn();

function redirectWithMessage(string $message): never
{
    if ($_SESSION['accountType'] == "Admin") {
        header("Location: ../View/superAdmin.php?msg=" . urlencode($message));
        exit();
    } else {
        header("Location: ../View/facultyDash.php?msg=" . urlencode($message));
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithMessage('error');
}

$role = $_POST['user-access'] ?? '';

$firstName = trim($_POST['firstName'] ?? '');
$lastName  = trim($_POST['lastName'] ?? '');
$contact   = trim($_POST['contact'] ?? '');
$email     = trim($_POST['email'] ?? '');
$accountID = trim($_POST['accountID_display'] ?? '');

if ($firstName === '' || $lastName === '' || $email === '') {
    redirectWithMessage('error');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectWithMessage('error');
}

try {
    if ($role === 'student') {
        $memberID = filter_input(INPUT_POST, 'memberID', FILTER_VALIDATE_INT);

        if (!$memberID) {
            redirectWithMessage('error');
        }

        $studyLevel    = trim($_POST['studyLevel'] ?? '');
        $programStrand = trim($_POST['programStrand'] ?? '');
        $yearLevel     = trim($_POST['yearLevel'] ?? '');
        $section       = trim($_POST['section'] ?? '');

        $allowedLevels = ['elementary', 'junior-high', 'senior-high', 'college'];

        if (
            !in_array($studyLevel, $allowedLevels, true) ||
            $yearLevel === '' ||
            $section === ''
        ) {
            redirectWithMessage('error');
        }

        $sql = "
            UPDATE tblmembers
            SET FirstName = ?,
                LastName = ?,
                ContactNo = ?,
                Email = ?,
                StudyLevel = ?,
                ProgramStrand = ?,
                YearLevel = ?,
                Section = ?,
                AccountID = ?
            WHERE memberID = ?
        ";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $firstName,
            $lastName,
            $contact,
            $email,
            $studyLevel,
            $programStrand,
            $yearLevel,
            $section,
            $accountID,
            $memberID
        ]);

    } elseif ($role === 'staff') {
        $facultyID = filter_input(INPUT_POST, 'facultyID', FILTER_VALIDATE_INT);

        if (!$facultyID) {
            redirectWithMessage('error');
        }

        $sql = "
            UPDATE tblstaff
            SET FirstName = ?,
                LastName = ?,
                ContactNo = ?,
                Email = ?
            WHERE facultyID = ?
        ";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $firstName,
            $lastName,
            $contact,
            $email,
            $facultyID
        ]);

    } else {
        redirectWithMessage('error');
    }

    redirectWithMessage('updated');

} catch (PDOException $e) {
    // Log the exception server-side; avoid exposing database details to users.
    error_log($e->getMessage());
    redirectWithMessage('error' . $e->getMessage());
}
