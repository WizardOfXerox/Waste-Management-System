<?php

function exploreBooks(PDO $conn): void
{
    try {
        $sql = "SELECT AccessionNo, Title, Author, Publisher
                FROM tblBooks
                WHERE Remarks = :remarks
                ORDER BY Title";

        $stmt = $conn->prepare($sql);
        $stmt->execute(['remarks' => 'Available']);

        if (!$stmt->rowCount()) {
            echo "No available books found.";
            return;
        }

        echo '<div class="row row-cols-1 row-cols-sm-6 g-3 flex-wrap">';

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $accessionNo = $row['AccessionNo'];
            $title = $row['Title'];
            $author = $row['Author'];
            $publisher = $row['Publisher'] ?? '';

            $abbr = '';
            foreach (preg_split('/\s+/', trim($title)) as $word) {
                if ($word !== '') {
                    $abbr .= strtoupper(substr($word, 0, 1));
                }
                if (strlen($abbr) >= 5) {
                    break;
                }
            }

            echo '<div class="col"><div class="card"><div class="card-body">';
            echo '<div class="book-front" style="background-color: #1a5c2a;">';
            echo '<h3 class="bookTitle">' . htmlspecialchars($abbr, ENT_QUOTES, 'UTF-8') . '</h3>';
            echo '</div>';

            echo '<span class="badge text-bg-primary">'
                . htmlspecialchars($publisher, ENT_QUOTES, 'UTF-8') . '</span>';
            echo '<h5 class="card-title">'
                . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h5>';
            echo '<p class="card-text">'
                . htmlspecialchars($author, ENT_QUOTES, 'UTF-8') . '</p>';

            echo '</div></div></div>';
        }

        echo '</div>';
    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Could not load available books.";
    }
}

function borrowingBooks(PDO $conn): void
{
    try {
        $sql = "SELECT l.BorrowID,
                       b.Title AS BookTitle,
                       DATE_FORMAT(l.DateBorrowed, '%m/%d/%Y') AS DateBorrowed,
                       DATE_FORMAT(l.DueDate, '%m/%d/%Y') AS DueDate,
                       CASE
                           WHEN l.DueDate < CURRENT_DATE THEN 'Overdue'
                           ELSE 'Not overdue'
                       END AS OverdueStatus
                FROM tblBookLoans AS l
                INNER JOIN tblBooks AS b ON b.AccessionNo = l.AccessionNo
                WHERE l.Status = :status
                  AND l.MembershipID = :membershipID
                  AND l.DateReturned IS NULL
                ORDER BY l.DueDate ASC";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'status' => 'borrowed',
            'membershipID' => $_SESSION['user_id'] ?? null,
        ]);

        if (!$stmt->rowCount()) {
            echo "No active loans found.";
            return;
        }

        echo '<div class="row row-cols-1 row-cols-md-5 g-3 flex-wrap">';

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

            $abbr = '';
            foreach (preg_split('/\s+/', trim($row['BookTitle'])) as $word) {
                if ($word !== '') {
                    $abbr .= strtoupper(substr($word, 0, 1));
                }
                if (strlen($abbr) >= 5) {
                    break;
                }
            }

            echo '<div class="col"><div class="card"><div class="card-body">';
            echo '<div class="book-front" style="background-color: #1a5c2a;">';
            echo '<h3 class="bookTitle">' . htmlspecialchars($abbr, ENT_QUOTES, 'UTF-8') . '</h3>';
            echo '</div>';

            echo '<span class="badge text-bg-primary">Status: '
                . htmlspecialchars($row['OverdueStatus'], ENT_QUOTES, 'UTF-8') . '</span>';
            echo '<h5 class="card-title">'
                . htmlspecialchars($row['BookTitle'], ENT_QUOTES, 'UTF-8') . '</h5>';
            echo '<p class="card-text">Date Borrowed: '
                . htmlspecialchars($row['DateBorrowed'], ENT_QUOTES, 'UTF-8') . '</p>';
            echo '<p class="card-text">Due Date: '
                . htmlspecialchars($row['DueDate'], ENT_QUOTES, 'UTF-8') . '</p>';
            echo '</div></div></div>';
        }

        echo '</div>';
    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Could not load active loans.";
    }
}

function showReturnedBooks(PDO $conn): void
{
    try {
        $sql = "SELECT l.BorrowID,
                       b.Title AS BookTitle,
                       DATE_FORMAT(l.DateBorrowed, '%m/%d/%Y') AS DateBorrowed,
                       DATE_FORMAT(l.DateReturned, '%m/%d/%Y') AS DateReturned,
                       CASE
                           WHEN l.DateReturned > l.DueDate THEN 'Overdue'
                           ELSE 'Not overdue'
                       END AS OverdueStatus,
                       GREATEST(DATEDIFF(l.DateReturned, l.DueDate), 0) * 10 AS Fine
                FROM tblBookLoans AS l
                INNER JOIN tblBooks AS b ON b.AccessionNo = l.AccessionNo
                WHERE l.Status = :status
                  AND l.MembershipID = :membershipID
                  AND l.DateReturned IS NOT NULL
                ORDER BY l.DateReturned DESC";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'status' => 'returned',
            'membershipID' => $_SESSION['user_id'] ?? null,
        ]);

        if (!$stmt->rowCount()) {
            echo "No returned books found.";
            return;
        }

        echo '<thead><tr>
                <th>Borrow ID</th>
                <th>Book Title</th>
                <th>Date Borrowed</th>
                <th>Date Returned</th>
                <th>Overdue Status</th>
                <th>Fine</th>
              </tr></thead><tbody>';

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars((string) $row['BorrowID'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars($row['BookTitle'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars($row['DateBorrowed'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars($row['DateReturned'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars($row['OverdueStatus'], ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>₱ ' . number_format((float) $row['Fine'], 2) . '</td>';
            echo '</tr>';
        }

        echo '</tbody>';
    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo "Could not load returned loans.";
    }
}
?>