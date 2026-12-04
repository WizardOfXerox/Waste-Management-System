<?php

function renderLoanCharts(PDO $conn, int $days = 7): void
{
    // Limit the range to the options shown in the UI.
    $days = in_array($days, [7, 14, 30], true) ? $days : 7;

    try {
        // Fill missing dates with zero so the line chart has one point per day.
        $sql = "SELECT DATE(DateBorrowed) AS BorrowDate, COUNT(*) AS LoanCount
                FROM tblBookLoans
                WHERE DateBorrowed >= CURRENT_DATE - INTERVAL :days DAY
                  AND DateBorrowed < CURRENT_DATE + INTERVAL 1 DAY
                GROUP BY DATE(DateBorrowed)
                ORDER BY BorrowDate";

        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':days', $days, PDO::PARAM_INT);
        $stmt->execute();

        $countsByDate = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $countsByDate[$row['BorrowDate']] = (int) $row['LoanCount'];
        }

        $dates = [];
        $counts = [];
        $today = new DateTimeImmutable('today');

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = $today->modify("-{$i} days")->format('Y-m-d');
            $dates[] = $date;
            $counts[] = $countsByDate[$date] ?? 0;
        }

        // Count borrowed loan records by the member's study level.
        $sql = "SELECT COALESCE(NULLIF(TRIM(m.StudyLevel), ''), 'Unspecified') AS StudyLevel,
                       COUNT(*) AS LoanCount
                FROM tblBookLoans AS l
                INNER JOIN tblMembers AS m ON m.memberID = l.MembershipID
                GROUP BY COALESCE(NULLIF(TRIM(m.StudyLevel), ''), 'Unspecified')
                ORDER BY StudyLevel";

        $stmt = $conn->query($sql);
        $levels = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo '<div class="row g-3 mb-3 top-analytics">';

        // Activity line chart
        echo '<div class="col-lg-6"><div class="card w-100 chart-card rounded-1"><div class="card-body">';
        echo '<h2 class="h6 card-title fs-5 fw-bold"><i class="bi bi-bar-chart-fill  me-2 fs-4"></i> Waste Level</h2>';
        echo '<div class="chart-box">';
        echo '<div class="bin-status">

        <i class="bi bi-triangle-fill text-success me-2"></i><span class="h6">Available <br>(below 70% capacity)</span>
        <i class="bi bi-triangle-fill text-warning me-2"></i><span class="h6">Nearly Full <br>(70-89% capacity)</span>
        <i class="bi bi-triangle-fill text-danger me-2"></i><span class="h6">Full<br>(70-89% capacity)</span>
        
        </div>';
        echo '<svg class="line-chart" viewBox="0 0 600 260" role="img" aria-label="Books borrowed per day">';

        $left = 50;
        $right = 580;
        $top = 20;
        $bottom = 220;
        $maxValue = max(1, ...$counts);
        $axisMax = (int) (ceil($maxValue / 5) * 5);
        $axisMax = max(5, $axisMax);

        // Grid and y-axis labels
        for ($i = 0; $i <= 5; $i++) {
            $y = $bottom - ($i * ($bottom - $top) / 5);
            $label = (int) round($axisMax * $i / 5);

            echo '<line class="grid-line" x1="' . $left . '" y1="' . $y
                . '" x2="' . $right . '" y2="' . $y . '"></line>';
            echo '<text class="axis-text" x="' . ($left - 8) . '" y="' . ($y + 4)
                . '" text-anchor="end">' . $label . '</text>';
        }

        $points = [];
        $xStep = count($dates) > 1
            ? ($right - $left) / (count($dates) - 1)
            : 0;

        foreach ($counts as $i => $count) {
            $x = $left + ($i * $xStep);
            $y = $bottom - ($count / $axisMax) * ($bottom - $top);
            $points[] = round($x, 1) . ',' . round($y, 1);
        }

        if (count($points) > 0) {
            $first = explode(',', $points[0]);
            $last = explode(',', $points[count($points) - 1]);
            $areaPoints = implode(' ', $points)
                . ' ' . $last[0] . ',' . $bottom
                . ' ' . $first[0] . ',' . $bottom;

            echo '<polygon class="line-area" points="' . $areaPoints . '"></polygon>';
            echo '<polyline class="line-path" points="' . implode(' ', $points) . '"></polyline>';

            foreach ($counts as $i => $count) {
                $x = $left + ($i * $xStep);
                $y = $bottom - ($count / $axisMax) * ($bottom - $top);
                $label = htmlspecialchars(
                    (new DateTimeImmutable($dates[$i]))->format('m-d-Y'),
                    ENT_QUOTES,
                    'UTF-8'
                );

                echo '<circle class="line-dot" cx="' . round($x, 1)
                    . '" cy="' . round($y, 1) . '" r="5">';
                echo '<title>' . $label . ': ' . $count . ' loans</title></circle>';

                // Keep labels readable for longer ranges.
                if ($days <= 7 || $i === 0 || $i === count($dates) - 1 || $i % 5 === 0) {
                    echo '<text class="axis-text" x="' . round($x, 1)
                        . '" y="244" text-anchor="middle">'
                        . htmlspecialchars(
                            (new DateTimeImmutable($dates[$i]))->format('m-d'),
                            ENT_QUOTES,
                            'UTF-8'
                        )
                        . '</text>';
                }
            }
        }

        echo '</svg></div></div></div></div>';

        // Study-level bar chart
        echo '<div class="col-lg-6"><div class="card w-100 chart-card rounded-1"><div class="card-body">';
        echo '<h2 class="h6 card-title fs-5 fw-bold"><i class="bi bi-geo-alt-fill  me-2 fs-4"></i> Bin Status</h2>';
        echo '<div class="chart-box"><div class="bar-chart" role="img" aria-label="Borrowed loans by study level">';

        if (!$levels) {
            echo '<p>No loan records found.</p>';
        } else {
            $maxLevelCount = max(array_map(
                static fn($row) => (int) $row['LoanCount'],
                $levels
            ));
            $maxLevelCount = max(1, $maxLevelCount);

            foreach ($levels as $row) {
                $level = (string) $row['StudyLevel'];
                $count = (int) $row['LoanCount'];
                $height = max(2, ($count / $maxLevelCount) * 100);

                echo '<div class="bar-col">';
                echo '<div class="bar-track" style="--h:' . $height . '%" title="'
                    . htmlspecialchars($level . ': ' . $count, ENT_QUOTES, 'UTF-8') . '">';
                echo '<span class="bar-value">' . $count . '</span>';
                echo '<span class="bar-fill"></span>';
                echo '</div>';
                echo '<span class="bar-label">'
                    . htmlspecialchars($level, ENT_QUOTES, 'UTF-8') . '</span>';
                echo '</div>';
            }
        }

        echo '</div></div></div></div></div>';
    } catch (PDOException $e) {
        error_log($e->getMessage());
        echo '<p>Could not load borrowing charts.</p>';
    }
}

function renderLibraryMonitoring(PDO $conn): void
{
    try {
        $monitoringSql = "SELECT
                    b.Title AS BookTitle,
                    CONCAT_WS(' ', m.FirstName, m.LastName) AS MemberName,
                    l.DateBorrowed,
                    l.DueDate,
                    l.DateReturned,
                    l.Status,
                    0 AS Fine
                  FROM tblBookLoans AS l
                  INNER JOIN tblBooks AS b ON b.AccessionNo = l.AccessionNo
                  INNER JOIN tblMembers AS m ON m.memberID = l.MembershipID
                  WHERE l.DateReturned IS NULL
                  ORDER BY l.DueDate ASC LIMIT 4";

        $monitoringRows = $conn->query($monitoringSql)->fetchAll(PDO::FETCH_ASSOC);

        $activitySql = "SELECT
                  b.Title AS BookTitle,
                  CONCAT_WS(' ', m.FirstName, m.LastName) AS MemberName,
                  l.DateBorrowed,
                  l.DueDate,
                  l.DateReturned,
                  l.Status,
                  CASE
                      WHEN l.DateReturned IS NOT NULL
                      THEN GREATEST(DATEDIFF(l.DateReturned, l.DueDate), 0) * 10
                      ELSE 0
                  END AS Fine
                FROM tblBookLoans AS l
                INNER JOIN tblBooks AS b ON b.AccessionNo = l.AccessionNo
                INNER JOIN tblMembers AS m ON m.memberID = l.MembershipID
                ORDER BY l.DateBorrowed DESC, l.BorrowID DESC
                LIMIT 4";

        $activityRows = $conn->query($activitySql)->fetchAll(PDO::FETCH_ASSOC);


        $renderRows = static function (array $loans): void {
            if (!$loans) {
                echo '<tr><td colspan="6">No loan records found.</td></tr>';
                return;
            }

            foreach ($loans as $loan) {
                $borrowed = new DateTimeImmutable($loan['DateBorrowed']);
                $due = new DateTimeImmutable($loan['DueDate']);
                $borrowDue = $borrowed->format('F j') . ' – ' . $due->format('j, Y');

                $returned = $loan['DateReturned']
                    ? (new DateTimeImmutable($loan['DateReturned']))->format('F j, Y')
                    : '—';

                $isReturned = $loan['DateReturned'] !== null;
                $statusLabel = $isReturned ? 'Returned' : 'Borrowed';
                $statusClass = $isReturned ? 'badge-returned' : 'badge-pending';

                echo '<tr>';
                echo '<td>' . htmlspecialchars($loan['BookTitle'], ENT_QUOTES, 'UTF-8') . '</td>';
                echo '<td>' . htmlspecialchars($loan['MemberName'], ENT_QUOTES, 'UTF-8') . '</td>';
                echo '<td>' . htmlspecialchars($borrowDue, ENT_QUOTES, 'UTF-8') . '</td>';
                echo '<td>' . htmlspecialchars($returned, ENT_QUOTES, 'UTF-8') . '</td>';
                echo '<td>' . ($isReturned
                    ? '₱ ' . number_format((float) $loan['Fine'], 2)
                    : '—') . '</td>';
                echo '<td><span class="badge-status ' . $statusClass . '">'
                    . $statusLabel . '</span></td>';
                echo '</tr>';
            }
        };

        echo '<div class="row g-3 mb-3">';

        echo '<div class="col-lg-6"><div class="card shadow-md chart-card w-100">';
        echo '<div class="card-body"><h2 class="h6 card-title fs-5 fw-bold"><i class="bi bi-trash-fill me-3 fs-4"></i>Trash Bins Monitoring</h2>';
        echo '<div class="table-responsive"><table class="table lms-table table-striped">';
        echo '<thead><tr><th>Book</th><th>Member</th><th>Borrow &amp; Due date</th>';
        echo '<th>Return Date</th><th>Fine</th><th>Status</th></tr></thead>';
        echo '<tbody>';
        $renderRows($monitoringRows);
        echo '</tbody></table></div></div></div></div>';

        // Recent activities: newest loan records, shown separately.
        echo '<div class="col-lg-6"><div class="card shadow-md chart-card w-100">';
        echo '<div class="card-body"><h2 class="h6 card-title fs-5 fw-bold"><i class="bi bi-clock-history me-3 fs-4"></i>Recent Loan Records</h2>';
        echo '<div class="table-responsive"><table class="table lms-table table-striped">';
        echo '<thead><tr><th>Book</th><th>Member</th><th>Borrow &amp; Due date</th>';
        echo '<th>Return Date</th><th>Fine</th><th>Status</th></tr></thead>';
        echo '<tbody>';
        $renderRows($activityRows);
        echo '</tbody></table></div></div></div></div>';

        echo '</div>';
    } catch (Throwable $e) {
        error_log($e->getMessage());
        echo '<p>Could not load library loan records.</p>';
    }
}

?>