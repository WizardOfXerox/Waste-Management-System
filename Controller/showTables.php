<!DOCTYPE html>
<html lang="en">



</html>

<style>
    tbody td form:nth-last-of-type(1) {
        margin: auto;
    }

    tbody td form button {
        color: #0B5ED7;
        padding: 4px 10px;
        font-size: 1rem;
        border: transparent;
        background-color: transparent;
        border-radius: 4px;
        margin: 0 6px;

    }


    tbody td form button:hover {
        background-color: #0B5ED7;
        color: #e5e6e9;
        transition: all 0.3s ease;
    }

    tbody td button:nth-child(2) {
        color: #FF4444;
        padding: 4px 10px;
        font-size: 1rem;
        border: transparent;
        background-color: transparent;
        border-radius: 4px;
        margin: 0 6px;

    }

    tbody td button:nth-child(2):hover {
        background-color: #FF4444;
        color: #e5e6e9;
        transition: all 0.3s ease;
    }


    tbody td button:nth-child(4){
        color: #FF4444;
        padding: 4px 10px;
        font-size: 1rem;
        border: transparent;
        background-color: transparent;
        border-radius: 4px;
        margin: 0 6px;
    }

    tbody td button:nth-child(4):hover {
        background-color: #FF4444;
        color: #e5e6e9;
        transition: all 0.3s ease;
    }

    tbody td button:nth-child(5){
        color: #FF4444;
        padding: 4px 10px;
        font-size: 1rem;
        border: transparent;
        background-color: transparent;
        border-radius: 4px;
        margin: 0 6px;
    }

    tbody td button:nth-child(5):hover {
        background-color: #FF4444;
        color: #e5e6e9;
        transition: all 0.3s ease;
    }



    tbody td form .bi-printer {
        color: #111113;
        padding: 4px 12px;
        font-size: 1.2rem;
        border: none;
        background-color: transparent;
    }

    tbody td a {
        text-decoration: none;
        color: var(--alt-text-color--);
        font-weight: 600;
        cursor: pointer;
        padding: 2px 8px;
        border-radius: 4px;
    }

    tbody td a:hover {
        color: var(--main-color--);
        border-bottom: 2px solid var(--main-color--);
    }


    #borrowedTable tbody td button:nth-child(1),
    #toReturnTable tbody td button:nth-child(1),
    #returnedTable tbody td button:nth-child(1) {
        opacity: 0;
        font-size: 2px;

    }
</style>
</head>

<body>

    <script>
        function confirmDelete(entryID, tableID) {
            const ok = confirm("Do you want to delete entry ID:" + entryID + "?");
            if (ok) {
                window.location.href = `../Controller/deleteEntry.php?entryID=${encodeURIComponent(entryID)}&tableID=${encodeURIComponent(tableID)}`;
            }
        }
    </script>

    <?php

    function showMembers($conn, $type)
    {
        try {
            $sql = "
            SELECT
                memberID,
                AccountID,
                FirstName,
                LastName,
                Email,
                StudyLevel,
                ProgramStrand,
                YearLevel,
                Section,
                ContactNo
            FROM tblMembers
            ORDER BY memberID
        ";

            $stmt = $conn->query($sql);
            $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!$members) {
                echo "<p>No records found.</p>";
                return;
            }

            $escape = static function ($value) {
                return htmlspecialchars((string) ($value ?? ""), ENT_QUOTES, "UTF-8");
            };

            echo '<thead>
                <tr>
                    <th>Membership ID </th>
                    <th>Student ID</th>
                    <th>Email</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>School Level</th>
                    <th>Program/Strand</th>
                    <th>Year Level</th>
                    <th>Section</th>
                    <th>Contact</th>
                    <th>Actions</th>
                </tr>
              </thead>
              <tbody>';

            foreach ($members as $row) {
                $memberID = (int) $row["memberID"];

                echo "<tr>";
                echo "<td>" . $escape($row["memberID"]) . "</td>";
                echo "<td>" . $escape($row["AccountID"]) . "</td>";
                echo "<td><a href='borrowingHistory.php?accountID="
                    . rawurlencode((string) $row["AccountID"]) . "'>"
                    . $escape($row["Email"]) . "</a></td>";
                echo "<td>" . $escape($row["FirstName"]) . "</td>";
                echo "<td>" . $escape($row["LastName"]) . "</td>";
                echo "<td>" . $escape($row["StudyLevel"]) . "</td>";
                echo "<td>" . $escape($row["ProgramStrand"]) . "</td>";
                echo "<td>" . $escape($row["YearLevel"]) . "</td>";
                echo "<td>" . $escape($row["Section"]) . "</td>";
                echo "<td>" . $escape($row["ContactNo"]) . "</td>";
                echo "<td>";

                echo "<form action='updateAccount.php' method='POST' style='display:inline;'>";

                echo "<input type='hidden' name='memberID' value='"
                    . $escape($row['memberID']) . "'>";

                echo "<input type='hidden' name='accountID' value='"
                    . $escape($row['AccountID']) . "'>";

                echo "<input type='hidden' name='user-access' value='student'>";

                echo "<input type='hidden' name='firstName' value='"
                    . $escape($row['FirstName']) . "'>";

                echo "<input type='hidden' name='lastName' value='"
                    . $escape($row['LastName']) . "'>";

                echo "<input type='hidden' name='email' value='"
                    . $escape($row['Email']) . "'>";

                echo "<input type='hidden' name='contact' value='"
                    . $escape($row['ContactNo']) . "'>";

                echo "<input type='hidden' name='studyLevel' value='"
                    . $escape($row['StudyLevel']) . "'>";

                echo "<input type='hidden' name='yearLevel' value='"
                    . $escape($row['YearLevel']) . "'>";

                echo "<input type='hidden' name='section' value='"
                    . $escape($row['Section']) . "'>";

                echo "<input type='hidden' name='programStrand' value='"
                    . $escape($row['ProgramStrand']) . "'>";

                echo "<button type='submit' class='btn btn-primary btn-sm' aria-label='Edit member'>";
                echo "<i class='bi bi-pencil-square'></i>";
                echo "</button>";

                echo "</form>";


                echo '<input id="memberId" type="hidden" value="'
                    . $escape($row["memberID"]) . '">';
                echo "<button type='button'
                    class='btn btn-outline-primary btn-sm write-member-tag'
                    data-member-id='" . $escape($row["memberID"]) . "'
                    aria-label='Write NFC tag for this member'>";
                echo "<i class='bi bi-nfc'></i> Write tag";
                echo "</button>";

                if ($type == "Admin") {
                    echo "<button onclick='confirmDelete(" . $row['memberID'] . ",1 )'><i class='bi bi-trash3-fill'></i></button>";
                }
                echo "</td>";
                echo "</tr>";
            }

            echo "</tbody>";

        } catch (PDOException $e) {
            error_log($e->getMessage());
            echo "<p>Unable to load member records.</p>";
        }
    }


    function showFaculty($conn)
    {
        // $actionButtons = '<button class="btn btn-primary btn-sm"><i class="bi bi-pencil-square" id="btnEdit"></i></button>
        //                   <button class="btn btn-danger btn-sm"><i class="bi bi-trash3-fill" id="btnDelete"></i></button>';
        try {
            $sql = "SELECT facultyID, FirstName, LastName, Email, ContactNo FROM tblstaff";
            // Execute the SQL query
            $result = $conn->query($sql);
            // Process the result set
            if ($result->rowCount() > 0) {
                echo
                    '<thead>
                        <tr>
                            <th>Faculty ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Contact No.</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>';

                $escape = static function ($value) {
                    return htmlspecialchars((string) ($value ?? ""), ENT_QUOTES, "UTF-8");
                };
                // Output data of each row
                while ($row = $result->fetch()) {
                    echo "<tr>";
                    echo "<td>" . $row['facultyID'] . "</td>";
                    echo "<td>" . $row['FirstName'] . "</td>";
                    echo "<td>" . $row['LastName'] . "</td>";
                    echo "<td>" . $row['Email'] . "</td>";
                    echo "<td>" . $row['ContactNo'] . "</td>";
                    echo "<td>";

                    echo "<form action='updateAccount.php' method='POST' style='display:inline;'>";
                    echo "<input type='hidden' name='facultyID' value='"
                        . $escape($row['facultyID']) . "'>";

                    echo "<input type='hidden' name='user-access' value='staff'>";

                    echo "<input type='hidden' name='firstName' value='"
                        . $escape($row['FirstName']) . "'>";

                    echo "<input type='hidden' name='lastName' value='"
                        . $escape($row['LastName']) . "'>";

                    echo "<input type='hidden' name='email' value='"
                        . $escape($row['Email']) . "'>";

                    echo "<input type='hidden' name='contact' value='"
                        . $escape($row['ContactNo']) . "'>";

                    echo "<button type='submit'><i class='bi bi-pencil-square'></i></button>";
                    echo "</form>";

                    echo "<button onclick='confirmDelete(" . $row['facultyID'] . ",5 )'><i class='bi bi-trash3-fill trash'></i></button>";

                    echo "</td>";
                    echo "</tr>";
                }
                echo "</tbody>";
                unset($result);
            } else {
                echo "No records found.";
            }

        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }



    function showBooks($conn, $type)
    {
        try {
            $escape = static function ($value) {
                return htmlspecialchars((string) ($value ?? ""), ENT_QUOTES, "UTF-8");
            };
            $sql = "SELECT AccessionNo, CallNo, Title, Author, Copyright, Publisher, Remarks FROM tblbooks";
            // Execute the SQL query
            $result = $conn->query($sql);
            // Process the result set
            if ($result->rowCount() > 0) {
                echo
                    '<thead>
                <tr>
                    <th>Accession #</th>
                    <th>Call #</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Copyright</th>
                    <th>Publisher</th>
                    <th>Remarks</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>';
                // Output data of each row
                while ($row = $result->fetch()) {
                    echo "<tr>";
                    echo "<td>" . $row['AccessionNo'] . "</td>";
                    echo "<td>" . $row['CallNo'] . "</td>";
                    echo "<td> <a href='viewBook.php?id=" . $row['AccessionNo'] . "'>" . $row['Title'] . "</a> </td>";
                    echo "<td>" . $row['Author'] . "</td>";
                    echo "<td>" . $row['Copyright'] . "</td>";
                    echo "<td>" . $row['Publisher'] . "</td>";

                    //status: Available, Borrowed, Lost, Damaged
                    switch ($row['Remarks']) {
                        case "Available": //green
                            echo '<td><span class="badge-status badge-available">Available</span></td>';
                            break;
                        case "Borrowed": //yellow
                            echo '<td><span class="badge-status badge-borrowed">Borrowed</span></td>';
                            break;
                        case "Discarded": //black??
                            echo '<td><span class="badge-status badge-discarded">Discarded</span></td>';
                            break;
                        case "To Carbag": //blue
                            echo '<td><span class="badge-status badge-to-carbag">To Carbag</span></td>';
                            break;
                        case "Missing": //red
                            echo '<td><span class="badge-status badge-missing">Missing</span></td>';
                            break;
                        case "Damaged": //red
                            echo '<td><span class="badge-status badge-borrowed">Damaged</span></td>';
                            break;
                    }
                    echo "<td>";

                    echo "<form action='updateBook.php' method='POST' style='display:inline;'>";
                    echo "<input type='hidden' name='id' value='" . htmlspecialchars($row['AccessionNo']) . "'>";
                    echo "<input type='hidden' name='callNo' value='" . htmlspecialchars($row['CallNo']) . "'>";
                    echo "<input type='hidden' name='title' value='" . htmlspecialchars($row['Title']) . "'>";
                    echo "<input type='hidden' name='author' value='" . htmlspecialchars($row['Author']) . "'>";
                    echo "<input type='hidden' name='copyright' value='" . htmlspecialchars($row['Copyright']) . "'>";
                    echo "<input type='hidden' name='publisher' value='" . htmlspecialchars($row['Publisher']) . "'>";
                    echo "<input type='hidden' name='remarks' value='" . htmlspecialchars($row['Remarks']) . "'>";
                    echo "<button type='submit'><i class='bi bi-pencil-square'></i></button>";
                    echo "</form>";

                    echo '<input id="AccessionNo" type="hidden" value="'
                        . $escape($row["AccessionNo"]) . '">';
                    echo "<button type='button'
                        class='btn btn-outline-primary btn-sm write-book-tag'
                        data-accession-no='" . $escape($row["AccessionNo"]) . "'>
                        Write book tag
                    </button>";
                    echo "<i class='bi bi-nfc'></i>";
                    echo "</button>";

                    if ($type == "Admin") {
                        echo "<button onclick='confirmDelete(" . $row['AccessionNo'] . ",2 )'><i class='bi bi-trash3-fill'></i></button>";
                    }
                    echo "</td>";
                    echo "</tr>";
                }
                echo "</tbody>";
                unset($result);
            } else {
                echo "No records found.";
            }

        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    function showBorrowed($conn)
    {
        try {
            $sql = "
            SELECT
                l.BorrowID,
                l.AccessionNo,
                b.Title AS BookTitle,
                m.memberID,
                CONCAT(m.FirstName, ' ', m.LastName) AS Borrower,
                DATE_FORMAT(l.DateBorrowed, '%m/%d/%Y') AS DateBorrowed,
                DATE_FORMAT(l.DueDate, '%m/%d/%Y') AS DueDate,
                CASE
                    WHEN l.DueDate < CURRENT_DATE THEN 'Overdue'
                    ELSE 'Not overdue'
                END AS OverdueStatus
            FROM tblBookLoans AS l
            INNER JOIN tblBooks AS b
                ON b.AccessionNo = l.AccessionNo
            INNER JOIN tblMembers AS m
                ON m.memberID = l.MembershipID
            WHERE l.DateReturned IS NULL
            ORDER BY l.DueDate ASC
        ";

            $stmt = $conn->query($sql);

            $escape = static function ($value) {
                return htmlspecialchars((string) ($value ?? ""), ENT_QUOTES, "UTF-8");
            };

            echo '<thead>
                <tr>
                    <th>Borrow ID</th>
                    <th>Accession No.</th>
                    <th>Book Title</th>
                    <th>Member ID</th>
                    <th>Borrower</th>
                    <th>Date Borrowed</th>
                    <th>Due Date</th>
                    <th>Overdue Status</th>
                    <th>Action</th>
                </tr>
              </thead>
              <tbody>';

            $hasRows = false;

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $hasRows = true;
                $borrowID = (int) $row["BorrowID"];

                echo "<tr>";
                echo "<td>" . $borrowID . "</td>";
                echo "<td>" . $escape($row["AccessionNo"]) . "</td>";
                echo "<td>" . $escape($row["BookTitle"]) . "</td>";
                echo "<td>" . $escape($row["memberID"]) . "</td>";
                echo "<td>" . $escape($row["Borrower"]) . "</td>";
                echo "<td>" . $escape($row["DateBorrowed"]) . "</td>";
                echo "<td>" . $escape($row["DueDate"]) . "</td>";

                if ($row["OverdueStatus"] === "Overdue") {
                    echo '<td><span class="badge bg-danger p-2">Overdue</span></td>';
                } else {
                    echo '<td><span class="badge bg-success p-2">Not overdue</span></td>';
                }

                echo "<td>";
                echo "<form action='../Controller/markReturned.php' method='POST' "
                    . "onsubmit=\"return confirm('Mark this book as returned?');\">";
                echo "<input type='hidden' name='BorrowID' value='" . $borrowID . "'>";
                echo "<button type='submit' class='btn btn-success btn-sm' "
                    . "aria-label='Mark as returned' title='Mark as returned'>";
                echo "<i class='bi bi-arrow-return-left'></i>  Mark as returned";
                echo "</button>";
                echo "</form>";
                echo "</td>";

                echo "</tr>";
            }

            if (!$hasRows) {
                echo '<tr><td colspan="9">No active loans found.</td></tr>';
            }

            echo "</tbody>";

        } catch (PDOException $e) {
            error_log($e->getMessage());
            echo '<tbody><tr><td colspan="9">Unable to load borrowed books.' . $e->getMessage() . '</td></tr></tbody>';
        }
    }

    function showReturned(PDO $conn)
    {
        $stmt = $conn->prepare("
        SELECT
            bl.BorrowID,
            bl.AccessionNo,
            b.Title AS BookTitle,
            m.memberID AS MemberID,
            CONCAT(m.FirstName, ' ', m.LastName) AS BorrowedBy,
            DATE_FORMAT(bl.DateBorrowed, '%m/%d/%Y') AS DateBorrowed,
            DATE_FORMAT(bl.DueDate, '%m/%d/%Y') AS DueDate,
            DATE_FORMAT(bl.DateReturned, '%m/%d/%Y') AS ReturnDate,
            CASE
                WHEN bl.DateReturned > bl.DueDate THEN 'Overdue'
                ELSE 'On time'
            END AS OverdueStatus
        FROM tblBookLoans AS bl
        JOIN tblBooks AS b
            ON b.AccessionNo = bl.AccessionNo
        JOIN tblMembers AS m
            ON m.memberID = bl.MembershipID
        WHERE bl.DateReturned IS NOT NULL
        ORDER BY bl.DateReturned DESC
    ");

        $stmt->execute();
        $returnedLoans = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo '<thead><tr>';
        echo '<th>BorrowID</th>';
        echo '<th>AccessionNo</th>';
        echo '<th>BookTitle</th>';
        echo '<th>Member ID</th>';
        echo '<th>Borrowed</th>';
        echo '<th>DateBorrowed</th>';
        echo '<th>DueDate</th>';
        echo '<th>ReturnDate</th>';
        echo '<th>Overdue status</th>';
        echo '</tr></thead><tbody>';

        foreach ($returnedLoans as $loan) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($loan['BorrowID']) . '</td>';
            echo '<td>' . htmlspecialchars($loan['AccessionNo']) . '</td>';
            echo '<td>' . htmlspecialchars($loan['BookTitle']) . '</td>';
            echo '<td>' . htmlspecialchars($loan['MemberID']) . '</td>';
            echo '<td>' . htmlspecialchars($loan['BorrowedBy']) . '</td>';
            echo '<td>' . htmlspecialchars($loan['DateBorrowed']) . '</td>';
            echo '<td>' . htmlspecialchars($loan['DueDate']) . '</td>';
            echo '<td>' . htmlspecialchars($loan['ReturnDate']) . '</td>';
            echo '<td>' . htmlspecialchars($loan['OverdueStatus']) . '</td>';
            echo '</tr>';
        }

        if (empty($returnedLoans)) {
            echo '<tr><td colspan="9">No returned books found.</td></tr>';
        }

        echo '</tbody>';
    }

    //showTable for activity logs
    // function showReturned($conn, $type)
    // {
    //     try {
    //         $sql = "SELECT ReturnID, Member, BookTitle, BorrowedDate, ReturnedDate, Fine FROM tblreturnedlist";
    //         // Execute the SQL query
    //         $result = $conn->query($sql);
    //         // Process the result set
    //         if ($result->rowCount() > 0) {
    //             echo
    //                 '<thead>
    //             <tr>
    //                 <th>ID</th>
    //                 <th>Timestamp</th>
    //                 <th>Email</th>
    //                 <th>Contact</th>
    //                 <th>Purpose</th>
    //                 <th>Book Title</th>
    //                 <th>Status</th>
    

    //             </tr>
    //         </thead>
    //         <tbody>';
    //             // Output data of each row
    //             while ($row = $result->fetch()) {
    //                 echo "<tr>";
    //                 echo "<td>" . $row['ReturnID'] . "</td>";
    //                 echo "<td>" . $row['ReturnID'] . "</td>";       //change to timestamp
    //                 echo "<td>" . $row['Member'] . "</td>";         //change to borrower email
    //                 echo "<td>" . $row['BorrowedDate'] . "</td>";   //change to borrower contact                    
    //                 echo "<td>" . $row['BookTitle'] . "</td>";      //change to purpose: borrow/return  
    //                 echo "<td>" . $row['BookTitle'] . "</td>";      //change to book title
    //                 echo "<td>" . $row['BookTitle'] . "</td>";      //change to status: success/failed
    
    //                 echo "</tr>";
    
    //             }
    //             echo "</tbody>";
    //             unset($result);
    //         } else {
    //             echo "No records found.";
    //         }
    
    //     } catch (PDOException $e) {
    //         echo "Error: " . $e->getMessage();
    //     }
    // }
    
    //supposed showTable for deleteRecently
    
    // function showdeletedRecently($conn, $type)
    // {
    //     try {
    //         $sql = "SELECT ReturnID, Member, BookTitle, BorrowedDate, ReturnedDate, Fine FROM tblreturnedlist";
    //         // Execute the SQL query
    //         $result = $conn->query($sql);
    //         // Process the result set
    //         if ($result->rowCount() > 0) {
    //             echo
    //                 '<thead>
    //             <tr>
    //                 <th>ID</th>
    //                 <th>Timestamp</th>
    //                 <th>Email</th>
    //                 <th>Contact</th>
    //                 <th>Purpose</th>
    //                 <th>Book Title</th>
    //                 <th>Status</th>
    //                 <th>Action</th>
    

    //             </tr>
    //         </thead>
    //         <tbody>';
    //             // Output data of each row
    //             while ($row = $result->fetch()) {
    //                 echo "<tr>";
    //                 echo "<td>" . $row['ReturnID'] . "</td>";
    //                 echo "<td>" . $row['ReturnID'] . "</td>";       //change to timestamp
    //                 echo "<td>" . $row['Member'] . "</td>";         //change to borrower email
    //                 echo "<td>" . $row['BorrowedDate'] . "</td>";   //change to borrower contact                    
    //                 echo "<td>" . $row['BookTitle'] . "</td>";      //change to purpose: borrow/return  
    //                 echo "<td>" . $row['BookTitle'] . "</td>";      //change to book title
    //                 echo "<td>" . $row['BookTitle'] . "</td>";      //change to status: success/failed
    //                 echo "<td><button class='btn btn-outline-success'><i class='bi bi-arrow-counterclockwise'></i> Restore</button></td>";
    //                 echo "</tr>";
    
    //             }
    //             echo "</tbody>";
    //             unset($result);
    //         } else {
    //             echo "No records found.";
    //         }
    
    //     } catch (PDOException $e) {
    //         echo "Error: " . $e->getMessage();
    //     }
    // }
    



    //supposedshowTable for reports 
    
    // function showBorrowed($conn)
    // {
    //     try {
    //         $sql = "SELECT BorrowID, Name, MembershipID, BookTitle, BookID, DateBorrowed, DueDate, DATEDIFF(CURRENT_DATE, DueDate) FROM tblborrowedlist";
    //         // Execute the SQL query
    //         $result = $conn->query($sql);
    //         // Process the result set
    //         if ($result->rowCount() > 0) {
    //             echo                              //Status: Borrowed, Pending, Returned         //Action: Edit, Delete, Print Receipt           
    //                 '<thead>                
    //             <tr>
    //                 <th>Timestamp</th>
    //                 <th>Borrow ID</th>
    //                 <th>Book Title</th>
    //                 <th>Accession No.</th>
    //                 <th>Borrower</th>
    //                 <th>Account ID</th>
    //                 <th>Date Borrowed</th>
    //                 <th>Due Date</th>
    //                 <th>Overdue Days </th>
    //                 <th>Status </th>
    //                 <th>Action</th> 
    //             </tr>
    //         </thead>
    //         <tbody>';
    //             // Output data of each row
    //             while ($row = $result->fetch()) {
    //                 echo "<tr>";
    //                 echo "<td>" . $row['BorrowID'] . "</td>";           //change to timestamp/
    //                 echo "<td>" . $row['BorrowID'] . "</td>";
    //                 echo "<td>" . $row['BookTitle'] . "</td>";
    //                 echo "<td>" . $row['MembershipID'] . "</td>";
    //                 echo "<td>" . $row['Name'] . "</td>";
    //                 echo "<td>" . $row['BookID'] . "</td>";
    //                 echo "<td>" . $row['DateBorrowed'] . "</td>";
    //                 echo "<td>" . $row['DueDate'] . "</td>";
    //                 echo "<td>" . $row['DATEDIFF(CURRENT_DATE, DueDate)'] . " days</td>";
    

    //                 // switch ($row['Status']) {
    //                 //     case "Overdue":
    //                 //         echo '<td><span class="badge-status badge-overdue">Overdue</span></td>';
    //                 //         break;
    //                 //     case "Borrowed":
    //                 //         echo '<td><span class="badge-status badge-borrowed">Borrowed</span></td>';
    //                 //         break;
    //                 // }
    
    //                 // echo "<td>";
    //                 // echo "<button type='submit'><i class='bi bi-pencil-square'></i></button>";
    //                 // echo "<button type='submit'><i class='bi bi-trash3-fill'></i></button>";
    //                 // echo "<button type='submit'><i class='bi bi-printer'></i></button>";
    //                 // echo "</td>";
    
    //                 echo"</tr>";
    //             }
    //             echo "</tbody>";
    //             unset($result);
    //         } else {
    //             echo "No records found.";
    //         }
    
    //     } catch (PDOException $e) {
    //         echo "Error: " . $e->getMessage();
    //     }
    // }
    

    ?>
</body>

</html>