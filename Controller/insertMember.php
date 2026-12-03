<?php

require_once "../Config/connDB.php";

$conn = $connDB->getConn();

function redirectWithMessage($message)
{
    if ($_SESSION['accountType'] == "Admin") {
        header("Location: ../View/superAdmin.php?msg=" . urlencode($message));
        exit();
    } else {
        header("Location: ../View/facultyDash.php?msg=" . urlencode($message));
        exit();
    }

}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirectWithMessage("error");
}

$role = $_POST["user-access"] ?? "";
$firstName = trim($_POST["firstName"] ?? "");
$lastName = trim($_POST["lastName"] ?? "");
$email = trim($_POST["email"] ?? "");
$contact = trim($_POST["contact"] ?? "");

if ($firstName === "" || $lastName === "" || $email === "" || $contact === "") {
    redirectWithMessage("error");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectWithMessage("error");
}

try {
    if ($role === "student") {
        $studyLevel = $_POST["studyLevel"] ?? "";
        $yearLevel = trim($_POST["yearLevel"] ?? "");
        $section = trim($_POST["section"] ?? "");
        $accountID = trim($_POST["accountID"] ?? "");
        $programStrand = trim($_POST["programStrand"] ?? "");

        $validLevels = [
            "elementary",
            "junior-high",
            "senior-high",
            "college"
        ];

        if (
            !in_array($studyLevel, $validLevels, true) ||
            $yearLevel === "" ||
            $section === "" ||
            $accountID === ""
        ) {
            redirectWithMessage("error");
        }

        // Program/strand is required only for senior high and college.
        if ($studyLevel === "senior-high" || $studyLevel === "college") {
            if ($programStrand === "") {
                redirectWithMessage("error");
            }
        } else {
            $programStrand = null;
        }

        $sql = "
            INSERT INTO tblMembers
                (FirstName, LastName, ContactNo, Email, StudyLevel,
                 ProgramStrand, YearLevel, Section, AccountID)
            VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, ?)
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
            $accountID
        ]);

    } elseif ($role === "staff") {
        $sql = "
            INSERT INTO tblStaff (FirstName, LastName, ContactNo, Email)
            VALUES (?, ?, ?, ?)
        ";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $firstName,
            $lastName,
            $contact,
            $email
        ]);

    } else {
        redirectWithMessage("error");
    }

    redirectWithMessage("added");

} catch (PDOException $e) {
    // Log details privately; don't display database errors to users.
    error_log($e->getMessage());
    redirectWithMessage("error");
}
