<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="styles.css">

    <script src="section.js"></script>
    <?php
    require_once "../Config/connDB.php";
    require_once "../Controller/showTables.php";
    require_once "../Controller/dashboardStats.php";
    require_once "../Controller/loanCharts.php";

    if (isset($_GET['msg'])) {
        if ($_GET['msg'] == 'added') {
            echo '<script> alert("Entry successfully added!"); </script>';
        } elseif ($_GET['msg'] == 'updated') {
            echo '<script> alert("Entry successfully updated!"); </script>';
        } elseif ($_GET['msg'] == 'deleted') {
            echo '<script> alert("Entry successfully deleted!"); </script>';
        } elseif ($_GET['msg'] == 'error') {
            echo '<script> alert("An unknown error has occurred!"); </script>';
        }
    }

    $conn = $connDB->getConn();

    session_start();
    $currentUserId = $_SESSION['user_id'] ?? null;
    $currentAccount = $_SESSION['accountType'];
    if ($currentUserId === null || $currentAccount != "Faculty") {
        header("Location: ../index.php?msg=denied");
        exit();
    }
    ?>

    <?php if (isset($_SESSION['name'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.getElementById("currentName").innerHTML = <?= json_encode($_SESSION['name']) ?>;
            });
        </script>
    <?php endif; ?>

    <?php if (isset($_SESSION['email'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.getElementById("currentEmail").innerHTML = <?= json_encode($_SESSION['email']) ?>;
            });
        </script>
    <?php endif; ?>
</head>

<body>


    <!-- ============== SIDEBAR ============== -->
    <div class="sidebar d-none d-md-block">
        <nav class="nav flex-column">


            <!-- System Abbreviation: LMS (Library Management System) -->
            <div class="card" id="brand">
                <img src="../View/SPIST_logo.jpg" alt="SPIST_logo">
            </div>

            <!-- User Information Section -->
            <div class="sidebar-user">
                <i class="bi bi-person-check avatar"></i>
                <div class="user-info">

                    <div class="label-name" id="currentName"></div>
                    <span class="label-active">Library Staff</span>
                    <span class="label-active">(Admin)</span>

                </div>
            </div>

            <!-- Sidebar navigation buttons -->
            <button class="nav-link nav-item-lms active" data-section="dashboard" onclick="showSection(this);">
                <span class="icon"><i class="bi bi-grid"></i></span>
                <span class="description">Dashboard</span> <span class="right-align"> > </span>
            </button>

            <button class="nav-link nav-item-lms" data-section="members" onclick="showSection(this);">
                <span class="icon"><i class="bi bi-people"></i></span>
                <span class="description">Members</span> <span class="right-align"> > </span>
            </button>

            <button class="nav-link nav-item-lms" data-section="books" onclick="showSection(this);">
                <span class="icon"><i class="bi bi-book"></i></i></span>
                <span class="description">Book Accessions</span> <span class="right-align"> > </span>
            </button>

            <button class="nav-link nav-item-lms" data-section="borrowed" onclick="showSection(this);">
                <span class="icon"> <i class="bi bi-bag-plus"></i></span>
                <span class="description">Borrowing Books</span> <span class="right-align"> > </span>
            </button>


            <button class="nav-link nav-item-lms" data-section="return" onclick="showSection(this);">
                <span class="icon"><i class="bi bi-arrow-return-left"></i></span>
                <span class="description">Return Books</span> <span class="right-align"> > </span>
            </button>

            <!-- <button class="nav-link nav-item-lms" data-section="database" onclick="showSection(this);">
                <span class="icon"><i class="bi bi-database"></i></span>
                <span class="description">Database Record</span>>
            </button> -->



        </nav>

        <div class="sidebar-footer">
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exitModal">Exit System
                <i class="bi bi-box-arrow-left me-1"></i>
            </button>
        </div>
    </div>

    <!-- MOBILE  SIDEBAR VIEW -->
    <div class="offcanvas offcanvas-start" id="mobileSidebar" tabindex="-1" aria-labelledby="mobileSidebarLabel"
        style="width: 260px; background-color: #1a5c2a ">


        <div class="offcanvas-header" style="background-color: #1a5c2a; border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                padding: 14px 16px;">
            <span id="mobileSidebarLabel"
                style="color: #fff; font-size: 1.1rem; font-weight: 700; letter-spacing: 2px;">LMS</span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>

        <div class="offcanvas-body p-0 d-flex flex-column">
            <div class="sidebar-user" style="background-color:#EBE1E1;">
                <div class="avatar"><i class="bi bi-person-badge"></i></div>
                <div class="user-info">
                    <div>
                        <span class="status-dot"></span>
                        <span class="label-active">active</span>
                    </div>
                    <span class="label-name">Faculty</span>
                    <div class="stud-email">faculty1@gmail.com</div>
                </div>
            </div>

            <nav class="nav flex-column flex-grow-1">
                <button class="nav-link nav-item-lms active" data-section="dashboard"
                    onclick="showSection(this); closeOffcanvas();">
                    <span class="icon"><i class="bi bi-house"></i></span>
                    <span class="description">Dashboard</span> <span class="right-align"> > </span>
                </button>

                <button class="nav-link nav-item-lms" data-section="members"
                    onclick="showSection(this); closeOffcanvas();">
                    <span class="icon"><i class="bi bi-people"></i></span>
                    <span class="description">Members</span> <span class="right-align"> > </span>
                </button>

                <button class="nav-link nav-item-lms" data-section="books"
                    onclick="showSection(this); closeOffcanvas();">
                    <span class="icon"><i class="bi bi-book"></i></span>
                    <span class="description">Book Accessions Section</span> <span class="right-align"> > </span>
                </button>

                <button class="nav-link nav-item-lms" data-section="borrowed"
                    onclick="showSection(this); closeOffcanvas();">
                    <span class="icon"><i class="bi bi-bag"></i></span>
                    <span class="description">Borrowed List</span> <span class="right-align"> > </span>
                </button>

                <button class="nav-link nav-item-lms" data-section="toreturn"
                    onclick="showSection(this); closeOffcanvas();">
                    <span class="icon"><i class="bi bi-back"></i></span>
                    <span class="description">To Return List</span> <span class="right-align"> > </span>
                </button>

                <button class="nav-link nav-item-lms" data-section="returned"
                    onclick="showSection(this); closeOffcanvas();">
                    <span class="icon"><i class="bi bi-arrow-return-left"></i></span>
                    <span class="description"> Returned List</span> <span class="right-align"> > </span>
                </button>
            </nav>

            <div class="sidebar-footer pb-4">
                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exitModal"
                    data-bs-dismiss="offcanvas">Logout
                    <i class="bi bi-box-arrow-left ms-1"></i>
                </button>
            </div>
        </div>
    </div>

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

            <!-- ============== DASHBOARD SECTION ============== -->
            <div id="section-dashboard" class="section active">

                <!-- //Status-cards -->
                <div class="row card-stat">
                    <div class="col-sm-2 ">
                        <div class="btn stat-card" data-section="books" onclick="showSection(this);"
                            style="background-color: #045224;">
                            <i class="bi bi-stack stat-icon"></i>
                            <div>
                                <?php countBooks($conn); ?>
                                <div class="stat-label">Total <br> Book Accessions</div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-sm-2">
                                    <div class="btn stat-card" data-section="books" onclick="showSection(this);" style="background-color: #116434;">
                                        <i class="bi bi-book-half stat-icon"></i>
                                        <div>
                                            <?php countBooks($conn); ?>
                                            <div class="stat-label">Total Book Compilations</div>
                                        </div>
                                    </div>
                                </div> -->
                    <div class="col-sm-2">
                        <div class="btn stat-card" data-section="members" onclick="showSection(this);"
                            style="background-color: #287936 ;">
                            <i class="bi bi-people-fill stat-icon"></i>
                            <div>
                                <?php countMembers($conn); ?>
                                <div class="stat-label">Registered <br> Members</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="btn stat-card" data-section="faculty" onclick="showSection(this);"
                            style="background-color: #268d3c;">
                            <i class="bi bi-person-badge stat-icon"></i>
                            <div>
                                <?php countFaculty($conn); ?>
                                <div class="stat-label">Staff <br> Members</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="btn stat-card" data-section="borrowed" onclick="showSection(this);"
                            style="background-color: #58a32d;">
                            <i class="bi bi-bag-plus-fill stat-icon"></i>
                            <div>
                                <?php countBorrowedBooks($conn); ?>
                                <div class="stat-label">Books <br> Borrowed</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="btn stat-card" data-section="returned" onclick="showSection(this);"
                            style="background-color: #3cac20; ;">
                            <i class="bi bi-back stat-icon"></i>
                            <div>
                                <?php countReturnedBooks($conn); ?>
                                <div class="stat-label">Books <br> Returned</div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php renderLoanCharts($conn, 7); ?>

                <?php renderLibraryMonitoring($conn); ?>
            </div>
        </div>

        <!-- ============== MEMBERS SECTION ============== -->
        <div id="section-members" class="section">
            <div class="panel">
                <div class="section-heading">
                    <div class="icon-box">
                        <i class="bi bi-people-fill"></i>
                        <span>Members Section</span>
                    </div>
                </div>

                <div class="toolbar">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="member-search" id="member-search" class="form-control"
                            placeholder="Search name, email, ..." oninput="filterTable('booksTable', this.value)">
                        <a href="addMember.php">
                            <button class="btn btn-success btn-md me-5">
                                <i class="bi bi-person-add me-1"></i> Create Account
                            </button>
                        </a>
                        <!-- <button class="btn btn-dark btn-md dl-file rounded-3" onclick="toggleForm(' ')"><i
                                    class="bi bi-download me-1"></i> Download</button> -->

                        <!-- <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="" id="checkDefault">
                                            <label class="form-check-label" for="checkDefault">
                                                Select All
                                            </label>
                                        </div> -->

                        <!-- <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle ms-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-filter"></i>Filter</button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#">Ascending</a></li>
                                                <li><a class="dropdown-item" href="#">Descending</a></li>
                                                <li><a class="dropdown-item" href="#">Something else here</a></li>
                                            </ul>
                                        </div> -->
                    </div>
                </div>

                <!-- <button class="btn btn-success btn-md" onclick="toggleForm('memberForm')"><i
                            class="bi bi-plus-lg"></i> Add Member</button> -->

                <!-- <button class="btn btn-danger btn-md" data-bs-toggle="modal" data-bs-target="#delModal" disabled
                        id="memberDelete"><i class="bi bi-trash3-fill"></i></button>
                    <button class="btn btn-primary btn-md" onclick="toggleForm('updateMember')" disabled
                        id="memberUpdate"><i class="bi bi-pencil-square"></i></button> -->


                <div class="table-responsive">
                    <table class="table lms-table table-striped" id="membersTable">

                        <?php showMembers($conn, "Faculty") ?>

                    </table>
                </div>

            </div>

        </div>

        <!-- ============== BOOKS SECTION ============== -->
        <div id="section-books" class="section">
            <div class="panel">
                <div class="section-heading">
                    <div class="icon-box">
                        <i class="bi bi-book-half"></i>
                        <span>Book Accessions Section</h5>
                    </div>
                </div>

                <div class="toolbar">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="member-search" id="member-search" class="form-control"
                            placeholder="Search borrower, date, status, ..."
                            oninput="filterTable('borrowingBooks', this.value)">

                        <a href="createBook.php">
                            <button class="btn btn-success btn-md " onclick="toggleForm('memberForm')"><i
                                    class="bi bi-plus-lg me-1"></i> Add a Book</button>
                        </a>

                        <!-- <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="checkDefault">x
                                        <label class="form-check-label" for="checkDefault">
                                            Select All
                                        </label>
                                    </div> -->

                        <!-- <div class="dropdown">
                                        <button class="btn btn-secondary dropdown-toggle ms-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-filter"></i>Filter</button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="#">Ascending</a></li>
                                            <li><a class="dropdown-item" href="#">Descending</a></li>
                                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                                        </ul>
                                    </div> -->
                    </div>
                </div>

                <!--      <button class="btn btn-warning btn-md" onclick="toggleForm('borrowForm')"><i
                                class="bi bi-bag-check me-1"></i>Borrow</button> -->

                <!-- <button class="btn btn-danger btn-md" data-bs-toggle="modal" data-bs-target="#delModal" disabled
                            id="bookDelete"><i class="bi bi-trash3-fill" id="btnDelete"></i></button>
                        <button class="btn btn-primary btn-md " onclick="toggleForm('updateBookForm')" disabled
                            id="bookUpdate"><i class="bi bi-pencil-square" id="btnEdit"></i></button> -->

                <div class="table-responsive">
                    <table class="table lms-table table-striped" id="booksTable">

                        <?php showBooks($conn, "Faculty") ?>

                    </table>
                </div>

                <!-- ================= ADD-BOOK FORM ================= -->
                <div class="form-section" id="bookForm">
                    <h6><i class="bi bi-bookmark-plus me-2"></i>Add New Book</h6>
                    <form action="../Controller/insertBook.php" method="post">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label">Title:</label>
                                <input type="text" class="form-control form-control-md" name="title" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Author:</label>
                                <input type="text" class="form-control form-control-md" name="author" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Genre:</label>
                                <select class="form-select form-select-xs" name="genre" required>
                                    <option value="Fiction">Fiction</option>
                                    <option value="Non-Fiction">Non-Fiction</option>
                                    <option value="Drama">Drama</option>
                                    <option value="Poetry">Poetry</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Category:</label>
                                <select class="form-select form-select-xs" name="category" required>
                                    <option value="Exclusive">Exclusive</option>
                                    <option value="Special">Special</option>
                                    <option value="Textbook">Textbook</option>
                                    <option value="Reference">Reference</option>
                                </select>
                            </div>

                            <div class="col-12 d-flex gap-3">
                                <button class="btn btn-success btn-sm" type="submit"><i
                                        class="bi bi-bookmark-plus me-2"></i>Add
                                    book</button>
                                <button class="btn btn-secondary btn-sm" onclick="  toggleForm('bookForm')"><i
                                        class="bi bi-backspace me-2"></i>Cancel</button>
                            </div>

                        </div>
                    </form>
                </div>

                <!-- ================= BORROW-BOOK FORM ================= -->
                <div class="form-section" id="borrowForm">
                    <h6><i class="bi bi-bag-plus me-2"></i>Borrow Book</h6>

                    <div class="row g-3">
                        <form action="../Controller/insertBorrowed.php" method="post">
                            <div class="col-md-4">
                                <label class="form-label">Book Number:</label>
                                <input type="text" class="form-control form-control-md" required name="bookID">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Membership Number:</label>

                                <input type="text" class="form-control form-control-md" required name="membershipID">

                            </div>
                            <br>
                            <div class="col-12 d-flex gap-3">
                                <button class="btn btn-warning btn-sm" type="submit"><i
                                        class="bi bi-bag-plus me-2"></i>Borrow</button>
                                <button class="btn btn-secondary btn-sm" onclick="toggleForm('borrowForm')"><i
                                        class="bi bi-backspace me-2"></i>Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ================= UPDATE BOOK FORM ================= -->
                <div class="form-section" id="updateBookForm">
                    <h6><i class="bi bi-bookmark-plus me-2"></i>Update Book</h6>
                    <form action="../Controller/updateBook.php" method="post">

                        <input type="hidden" name="bookID" id="bookID">

                        <div class="row g-6">
                            <div class="col-md-6">
                                <label class="form-label">Title:</label>
                                <input type="text" class="form-control form-control-md" name="title" required
                                    id="bookTitle">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Author:</label>
                                <input type="text" class="form-control form-control-md" name="author" required
                                    id="bookAuthor">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Genre:</label>
                                <select class="form-select form-select-xs" name="genre" required id="bookGenre">
                                    <option value="Fiction">Fiction</option>
                                    <option value="Non-Fiction">Non-Fiction</option>
                                    <option value="Drama">Drama</option>
                                    <option value="Poetry">Poetry</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Category:</label>
                                <select class="form-select form-select-xs" name="category" required id="bookCategory">
                                    <option value="Exclusive">Exclusive</option>
                                    <option value="Special">Special</option>
                                    <option value="Textbook">Textbook</option>
                                    <option value="Reference">Reference</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-3" style="margin-top: 1.2rem;">
                            <button class="btn btn-success btn-sm" type="submit"><i
                                    class="bi bi-bookmark-plus me-2"></i>Update
                                book</button>
                            <button class="btn btn-secondary btn-sm" onclick="toggleForm('updateBookForm')"><i
                                    class="bi bi-backspace me-2"></i>Cancel</button>
                        </div>

                </div>
                </form>
            </div>
        </div>
        <!-- ============== BORROWED SECTION ============== -->
        <div id="section-borrowed" class="section">
            <div class="panel">
                <div class="section-heading">
                    <div class="icon-box">
                        <i class="bi bi-bag-plus-fill"></i>
                        <span>Borrowing Section</span>
                    </div>
                </div>

                <div class="toolbar">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="member-search" id="member-search" class="form-control"
                            placeholder="Search borrower, date, status, ..."
                            oninput="filterTable('borrowingBooks', this.value)">
                        <a href="addBorrow.php">
                            <button class="btn btn-warning btn-md me-2" onclick="toggleForm('memberForm')"><i
                                    class="bi bi-bag-plus me-1"></i> Borrow a Book</button>
                        </a>
                        <!-- <a href="addReturn.php">
                                    <button class="btn btn-warning btn-md  me-5" onclick="toggleForm('memberForm')"><i
                                    class="bi bi-arrow-left me-1"></i> Returning Book</button>
                                </a> -->
                        <!-- <button class="btn btn-dark btn-md dl-file rounded-3" onclick="toggleForm('memberForm')"><i
                            class="bi bi-download me-1"></i> Download</button> -->

                        <!-- <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="checkDefault">x
                                    <label class="form-check-label" for="checkDefault">
                                        Select All
                                    </label>
                                </div> -->

                        <!-- <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle ms-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-filter"></i>Filter</button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Ascending</a></li>
                                        <li><a class="dropdown-item" href="#">Descending</a></li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                    </ul>
                                </div> -->
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table lms-table table-striped" id="borrowedTable">

                        <?php showBorrowed($conn) ?>

                    </table>
                </div>

                <div class="form-section" id="borrowForm">
                    <h6><i class="bi bi-bag-plus me-2"></i>Borrow Book</h6>

                    <div class="row g-3">
                        <form action="../Controller/insertBorrowed.php" method="post">
                            <div class="col-md-4">
                                <label class="form-label">Book Number:</label>
                                <input type="text" class="form-control form-control-md" required name="bookID">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Membership Number:</label>

                                <input type="text" class="form-control form-control-md" required name="membershipID">

                            </div>

                            <div class="col-12 d-flex gap-3">
                                <button class="btn btn-warning btn-sm" type="submit"><i
                                        class="bi bi-bag-plus me-2"></i>Borrow</button>
                                <button class="btn btn-secondary btn-sm" onclick="toggleForm('borrowForm')"><i
                                        class="bi bi-backspace me-2"></i>Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ================= UPDATE BORROWED FORM ================= -->
                <div class="form-section" id="updateBorrowedForm">
                    <h6><i class="bi bi-bookmark-plus me-2"></i>Update Borrowed Book</h6>
                    <form action="../Controller/updateBorrowed.php" method="post">

                        <input type="hidden" name="borrowedID" id="borrowedID">

                        <div class="row g-3">

                            <div class="col-md-2">
                                <label class="form-label">Member Name:</label>
                                <input type="text" class="form-control form-control-md" name="memberName" required
                                    id="borrowerName">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Membership ID:</label>
                                <div class="input-group">
                                    <div class="input-group-text">100</div>
                                    <input type="text" class="form-control form-control-md" name="membershipID" required
                                        id="borrowerID">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Book Title:</label>
                                <input type="text" class="form-control form-control-md" name="bookTitle" required
                                    id="borrowedBookTitle">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Book ID:</label>
                                <input type="text" class="form-control form-control-md" name="bookID" required
                                    id="borrowedBookID">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date Borrowed:</label>
                                <input type="text" class="form-control form-control-md" name="date" required
                                    id="borrowedDate">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Due Date:</label>
                                <input type="text" class="form-control form-control-md" name="dueDate" required
                                    id="borrowedDueDate">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Status:</label>
                                <select class="form-select form-select-xs" name="status" required id="borrowedStatus">
                                    <option value="Borrowed">Borrowed</option>
                                    <option value="Overdue">Overdue</option>
                                </select>
                            </div>
                            <div class="col-12 d-flex gap-3">
                                <button class="btn btn-success btn-sm" type="submit"><i
                                        class="bi bi-bookmark-plus me-2"></i>Update
                                    book</button>
                                <button class="btn btn-secondary btn-sm" onclick="toggleForm('updateBookForm')"><i
                                        class="bi bi-backspace me-2"></i>Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>




            </div>

            <!-- Borrow Receipt -->
            <div class="form-section-receipt" id="printBorrowForm">
                <div class="box">
                    <h3>Library Management System</h3>
                    <h5>Borrow Receipt</h5>
                    <p id="date-borrowed">03/06/2026</p>

                    <div class="receipt-details">
                        <div class="label">Borrow ID:</div>
                        <div class="value" id="borrow-id">.</div>

                        <div class="label">Book ID:</div>
                        <div class="value" id="book-id">.</div>

                        <div class="label">Title:</div>
                        <div class="value" id="title">.</div>

                        <div class="label">Membership Name:</div>
                        <div class="value" id="member-name">.</div>

                    </div>
                    <p class="dotted-top">Return date: <span class="return-date">2026-06-03</span></p>
                    <button class="btn btn-primary" onclick="toggleForm('printBorrowForm')">Done</button>
                </div>
            </div>

        </div>

        <!-- ============== RETURN SECTION ============== -->
        <div id="section-return" class="section">
            <div class="panel">
                <div class="section-heading">
                    <div class="icon-box">
                        <i class="bi bi-arrow-return-left"></i>
                        <span>Return Section</span>
                    </div>
                </div>

                <div class="toolbar">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="member-search" id="member-search" class="form-control"
                            placeholder="Search borrower, date, status, ..."
                            oninput="filterTable('borrowingBooks', this.value)">
                        <!-- <a href="addReturn.php">
                        <button class="btn btn-danger btn-md me-2" onclick="toggleForm('memberForm')"><i
                                class="bi bi-arrow-return-left me-1"></i> Return a Book</button>
                    </a> -->
                        <!-- <a href="addReturn.php">
                                    <button class="btn btn-warning btn-md  me-5" onclick="toggleForm('memberForm')"><i
                                    class="bi bi-arrow-left me-1"></i> Returning Book</button>
                                </a> -->
                        <!-- <button class="btn btn-dark btn-md dl-file rounded-3" onclick="toggleForm('memberForm')"><i
                            class="bi bi-download me-1"></i> Download</button> -->

                        <!-- <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="checkDefault">x
                                    <label class="form-check-label" for="checkDefault">
                                        Select All
                                    </label>
                                </div> -->

                        <!-- <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle ms-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-filter"></i>Filter</button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Ascending</a></li>
                                        <li><a class="dropdown-item" href="#">Descending</a></li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                    </ul>
                                </div> -->
                    </div>
                </div>

                <form action="../Controller/insertReturned.php" method="POST" id="toReturn">
                    <input type="hidden" id="toReturnID" name="returnID">
                    <input type="hidden" id="memberName" name="name">
                    <input type="hidden" id="returnedBookName" name="title">
                    <input type="hidden" id="dateBorrowed" name="borrowDate">
                    <input type="hidden" id="returnDueDate" name="dueDate">
                    <input type="hidden" id="overDue" name="overDue">

                </form>

                <div class="table-responsive">
                    <table class="table lms-table table-striped" id="toReturnTable">

                        <?php showReturned($conn); ?>

                    </table>
                </div>

                <!-- Return Receipt -->
                <div class="form-section-receipt" id="printReturnForm">
                    <div class="box">
                        <h3>Library Management System</h3>
                        <h5>Return Receipt</h5>
                        <p id="date-return">dd/mm/yyyy</p>

                        <div class="receipt-details">
                            <div class="label">Borrow ID:</div>
                            <div class="value" id="borrow-id">BR001</div>

                            <div class="label">Book ID:</div>
                            <div class="value" id="book-id">B004</div>

                            <div class="label">Membership ID:</div>
                            <div class="value" id="member-id">10018</div>

                            <div class="label">Date Borrowed:</div>
                            <div class="value" id="title">Dune</div>

                            <div class="label">Days Overdue:</div>
                            <div class="value" id="title">14</div>
                        </div>

                        <p class="dotted-top">Total: <span class="return-date"></span></p>
                        <button class="btn btn-primary">Done</button>
                    </div>

                </div>
            </div>
        </div>

    </div>






    <!-- ============== EXIT SYSTEM ============== -->
    <div class="modal fade" id="exitModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background-color: rgba(226, 11, 11, 0.952);">
                    <i class="bi bi-exclamation-diamond-fill  bi-exclamation-diamond-lg me-2"></i>
                    <h3 style="color: white;">Exit System</h3>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">Do you really want to exit the system?</div>
                <form>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                        <button type="submit" class="btn btn-primary" formaction="../index.php">Yes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- ============== DELETE CONFIRMATION ============== -->
    <div class="modal fade" id="delModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background-color: rgba(226, 11, 11, 0.952);">
                    <i class="bi bi-exclamation-diamond-fill  bi-exclamation-diamond-lg me-2"></i>
                    <h3 style="color: white;">Delete</h3>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="deleteConfirmation">Are you sure you want to delete it?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                    <form action="../Controller/deleteEntry.php" method="post">
                        <button type="submit" class="btn btn-primary">Yes</button>
                        <input type="hidden" name="deleteID" id="deleteID">
                        <input type="hidden" name="tableID" id="tableID">
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>

        //Date and Time Display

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


    </script>

    </div>





</body>

</html>