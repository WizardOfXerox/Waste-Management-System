<?php

require_once "../Config/connDB.php";
$conn = $connDB->getConn();

$id = $_POST["bookID"];
$callNo = $_POST["callNo"];
$title = $_POST["title"];
$author = $_POST["author"];
$copyright = $_POST["copyright"];
$publisher = $_POST["publisher"];
$remarks = $_POST["remarks"];


try {
    $sql = "UPDATE tblbooks SET CallNo=?, Title=?, Author=?, Copyright=?, Publisher=?, Remarks=? WHERE AccessionNo=?";
    // Prepare the SQL query template
    $stmt = $conn->prepare($sql);
    // Execute with values
    $stmt->execute([$callNo, $title, $author, $copyright, $publisher, $remarks, $id]);

    if ($_SESSION['accountType'] == "Admin") {
        header("Location: ../View/superAdmin.php?msg=updated");
        exit();
    } else {
        header("Location: ../View/facultyDash.php?msg=updated");
        exit();
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();

    if ($_SESSION['accountType'] == "Admin") {
        header("Location: ../View/superAdmin.php?msg=error");
        exit();
    } else {
        header("Location: ../View/facultyDash.php?msg=error");
        exit();
    }
}


?>