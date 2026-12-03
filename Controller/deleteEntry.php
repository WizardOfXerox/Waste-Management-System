<?php

require_once "../Config/connDB.php";
$conn = $connDB->getConn();

$tableID = $_GET['tableID'];
$entryID = $_GET['entryID'];

try {
    switch ($tableID) {
        case 1:
            $sql = "DELETE FROM tblmembers WHERE memberID=?";
            // Prepare the SQL query template
            break;
        case 2:
            $sql = "DELETE FROM tblbooks WHERE AccessionNo=?";
            // Prepare the SQL query template
            break;
        case 3:
            $sql = "DELETE FROM tblborrowedlist WHERE BorrowID=?";
            break;
        case 4:
            $sql = "DELETE FROM tblreturnedlist WHERE ReturnID=?";
            break;
        case 5:
            $sql = "DELETE FROM tblstaff WHERE facultyID=?";
            break;
    }
    $stmt = $conn->prepare($sql);
    $stmt->execute([$entryID]);

    header("Location: ../View/superAdmin.php?msg=deleted");
    exit();

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();

    header("Location: ../View/superAdmin.php?msg=error");
    exit();
}

?>