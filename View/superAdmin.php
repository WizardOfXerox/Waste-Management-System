<?php
// Runs before any HTML is sent so the redirect below can work.
require_once "../Config/connDB.php";
require_once "../Controller/showTables.php";
require_once "../Controller/dashboardStats.php";
require_once "../Controller/loanCharts.php";

$conn = $connDB->getConn();

session_start();
$currentUserId = $_SESSION['user_id'] ?? null;
$currentAccount = $_SESSION['accountType'] ?? null;
if ($currentUserId === null || $currentAccount != "Admin") {
    header("Location: ../index.php?msg=denied");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="styles.css">
    <script src="section.js" defer></script>




    <?php
    if (isset($_GET['msg'])) {
        if ($_GET['msg'] == 'added') {
            echo '<script> alert("Entry successfully added!"); </script>';
        } elseif ($_GET['msg'] == 'updated') {
            echo '<script> alert("Entry successfully updated!"); </script>';
        } elseif ($_GET['msg'] == 'deleted') {
            echo '<script> alert("Entry successfully deleted!"); </script>';
        } elseif ($_GET['msg'] == 'error') {
            echo '<script> alert("An unknown error has occurred!"); </script>';
        } elseif ($_GET['msg'] == 'borrowSuccess') {
            echo '<script> alert("Book borrowed successfully!"); </script>';
        } elseif ($_GET['msg'] == 'borrowFailUnavailable') {
            echo '<script> alert("The book is currently unavailable!"); </script>';
        } elseif ($_GET['msg'] == 'borrowFail2') {
            echo '<script> alert("User cannot borrow more than 3 books at a time!"); </script>';
        } elseif ($_GET['msg'] == 'borrowFail1') {
            echo '<script> alert("You already borrowed this book!"); </script>';
        }
    }
    ?>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const nameEl = document.getElementById("currentName");
            const emailEl = document.getElementById("currentEmail");

            <?php if (isset($_SESSION['name'])): ?>
                if (nameEl) nameEl.textContent = <?= json_encode($_SESSION['name']) ?>;
            <?php endif; ?>

            <?php if (isset($_SESSION['email'])): ?>
                if (emailEl) emailEl.textContent = <?= json_encode($_SESSION['email']) ?>;
            <?php endif; ?>
        });
    </script>
</head>


<body>

    <?php require_once __DIR__ . '/superAdminPartials/sidebar.php'; ?>

    <!-- ============== MAIN CONTENT ============== -->
    <div class="main-content">
        <div class="top-header d-flex justify-content-baseline align-items-center">
            <button class="btn-hamburger d-md-none" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar"
                aria-controls="mobileSidebar" aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>
            <div class="sys-sch">
                <span>Welcome, Administrator!</span>
                <p> Southern Philippines Institute of Science and Technology</p>
            </div>

            <div class="date-time">
                <div class="date">Monday, December 2, 2026</div>
                <div class="time">12:30 PM</div>
            </div>
        </div>
        <div class="page-body">

            <?php
            // Each section is its own file. Add/remove/reorder lines here.
            $sections = ['dashboard', 'members', 'faculty', 'books', 'borrowed', 'return', 'activity', 'reports'];
            foreach ($sections as $s) {
                require __DIR__ . "/superAdminsections/{$s}.php";
            }
            ?>

        </div>
    </div>

    <?php require_once __DIR__ . '/superAdminPartials/modals.php'; ?>


    <!-- //Date and Time Display -->

    <script>


        const timeElement = document.querySelector(".time");
        const dateElement = document.querySelector(".date");

        /**
         *
         * @param {Date} date
         */

        function formatTime(date) {
            const hours12 = date.getHours() % 12 || 12;
            const minutes = date.getMinutes();
            const amPm = date.getHours() >= 12 ? "PM" : "AM";

            return `${hours12.toString().padStart(2, "0")}:${minutes.toString().padStart(2, "0")} ${amPm}`;
        }

        /**
         *
         * @param {Date} date
         */

        function formatDate(date) {
            const DAYS = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday",];
            const MONTHS = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December",];

            return `${DAYS[date.getDay()]}, ${MONTHS[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()}`;
        }
        setInterval(() => {
            const now = new Date();

            dateElement.textContent = formatDate(now);
            timeElement.textContent = `| ${formatTime(now)}`;

        }, 200);

        const statusBox = document.getElementById("status");

        async function postApi(action, data) {
            const body = new URLSearchParams(data);
            const r = await fetch("../Controller/serialBridge.php?api=" + action, { method: "POST", body });
            const j = await r.json();
            if (!r.ok || !j.ok) throw new Error(j.error || "Request failed");
            return j;
        }
        async function start(mode) {
            try {
                const j = await postApi("start", { mode });
                statusBox.textContent = j.message;
            } catch (e) { statusBox.textContent = e.message; }
        }
        async function writeTag(type, inputId) {
            try {
                const id = document.getElementById(inputId).value.trim();
                const j = await postApi("write", { type, id });
                statusBox.textContent = j.message;
            } catch (e) { statusBox.textContent = e.message; }
        }
        async function poll() {
            try {
                const r = await fetch("../Controller/serialBridge.php?api=poll");
                const j = await r.json();
                if (j.messages?.length) statusBox.textContent = j.messages.join(" ");
            } catch (_) { }
        }
        
        setInterval(poll, 1000);


    </script>


</body>

</html>