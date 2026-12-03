<?php
function countMembers($conn)
{
    try {
        $sql = "SELECT count(memberID) as Count FROM tblmembers";
        // Execute the SQL query
        $result = $conn->query($sql);
        // Process the result set
        if ($result->rowCount() > 0) {
            // Output data of each row
            while ($row = $result->fetch()) {
                echo '<div class="stat-num">' . $row['Count'] . '</div>';
            }
            unset($result);
        } else {
            echo '<div class="stat-num">0</div>';
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function countFaculty($conn)
{
    try {
        $sql = "SELECT count(facultyID) as Count FROM tblstaff";
        // Execute the SQL query
        $result = $conn->query($sql);
        // Process the result set
        if ($result->rowCount() > 0) {
            // Output data of each row
            while ($row = $result->fetch()) {
                echo '<div class="stat-num">' . $row['Count'] . '</div>';
            }
            unset($result);
        } else {
            echo '<div class="stat-num">0</div>';
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function countBooks($conn)
{
    try {
        $sql = "SELECT count(AccessionNo) as Count FROM tblbooks";
        // Execute the SQL query
        $result = $conn->query($sql);
        // Process the result set
        if ($result->rowCount() > 0) {
            // Output data of each row
            while ($row = $result->fetch()) {
                echo '<div class="stat-num">' . $row['Count'] . '</div>';
            }
            unset($result);
        } else {
            echo '<div class="stat-num">0</div>';
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function countBorrowedBooks($conn)
{
    try {
        $sql = "SELECT count(BorrowID) as Count FROM tblbookloans WHERE Status = 'borrowed'";
        // Execute the SQL query
        $result = $conn->query($sql);
        // Process the result set
        if ($result->rowCount() > 0) {
            // Output data of each row
            while ($row = $result->fetch()) {
                echo '<div class="stat-num">' . $row['Count'] . '</div>';
            }
            unset($result);
        } else {
            echo '<div class="stat-num">0</div>';
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function countReturnedBooks($conn)
{
    try {
        $sql = "SELECT count(BorrowID) as Count FROM tblbookloans WHERE Status = 'returned'";
        // Execute the SQL query
        $result = $conn->query($sql);
        // Process the result set
        if ($result->rowCount() > 0) {
            // Output data of each row
            while ($row = $result->fetch()) {
                echo '<div class="stat-num">' . $row['Count'] . '</div>';
            }
            unset($result);
        } else {
            echo '<div class="stat-num">0</div>';
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function countOverdueBooks($conn)
{
    try {
        $sql = "SELECT count(BorrowID) as Count FROM tblbookloans WHERE Status != 'returned' AND DueDate < CURRENT_DATE";
        // Execute the SQL query
        $result = $conn->query($sql);
        // Process the result set
        if ($result->rowCount() > 0) {
            // Output data of each row
            while ($row = $result->fetch()) {
                echo '<div class="stat-num">' . $row['Count'] . '</div>';
            }
            unset($result);
        } else {
            echo '<div class="stat-num">0</div>';
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function countOverdueBooksStud($conn)
{
    try {
        $sql = "SELECT count(BorrowID) as Count FROM tblbookloans WHERE Status != 'returned' AND DueDate < CURRENT_DATE AND MembershipID =" . $_SESSION['user_id'];
        // Execute the SQL query
        $result = $conn->query($sql);
        // Process the result set
        if ($result->rowCount() > 0) {
            // Output data of each row
            while ($row = $result->fetch()) {
                echo '<div class="stat-num">' . $row['Count'] . '</div>';
            }
            unset($result);
        } else {
            echo '<div class="stat-num">0</div>';
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function countReturnedBooksStud($conn)
{
    try {
        $sql = "SELECT count(BorrowID) as Count FROM tblbookloans WHERE Status = 'returned' AND MembershipID =" . $_SESSION['user_id'];
        // Execute the SQL query
        $result = $conn->query($sql);
        // Process the result set
        if ($result->rowCount() > 0) {
            // Output data of each row
            while ($row = $result->fetch()) {
                echo '<div class="stat-num">' . $row['Count'] . '</div>';
            }
            unset($result);
        } else {
            echo '<div class="stat-num">0</div>';
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function countBorrowedBooksStud($conn)
{
    try {
        $sql = "SELECT count(BorrowID) as Count FROM tblbookloans WHERE Status = 'borrowed' AND MembershipID =" . $_SESSION['user_id'];
        // Execute the SQL query
        $result = $conn->query($sql);
        // Process the result set
        if ($result->rowCount() > 0) {
            // Output data of each row
            while ($row = $result->fetch()) {
                echo '<div class="stat-num">' . $row['Count'] . '</div>';
            }
            unset($result);
        } else {
            echo '<div class="stat-num">0</div>';
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function totalBorrowedBooks($conn)
{
    try {
        $sql = "SELECT count(BorrowID) as Count FROM tblbookloans WHERE MembershipID =" . $_SESSION['user_id'];
        // Execute the SQL query
        $result = $conn->query($sql);
        // Process the result set
        if ($result->rowCount() > 0) {
            // Output data of each row
            while ($row = $result->fetch()) {
                echo '<div class="stat-num">' . $row['Count'] . '</div>';
            }
            unset($result);
        } else {
            echo '<div class="stat-num">0</div>';
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>