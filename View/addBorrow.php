<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="libraryAdd.css">

    <? session_start();
    $currentUserId = $_SESSION['user_id'] ?? null;
    $currentAccount = $_SESSION['accountType'] ?? null;
    if ($currentUserId === null || $currentAccount != "Admin") {
        header("Location: ../index.php?msg=denied");
        exit();
    } ?>
</head>

<body>
    
    <div class="login-register-texts">
        <span>WELCOME TO</span>
        <h1>SPIST - LIBRARY SYSTEM </h1>
        <h5>Borrow, return, and manage books effortlessly. </h5>
    </div>

    <div class="container">
        <form action="../Controller/insertBorrowed.php" method="POST">
            <button class="btn"><a href="../View/superAdmin.php"><i class="bi bi-x-lg"></i></a></button>

        <div class="header">
            <img src="../View/SPIST_logo.jpg" alt="SPIST_logo">
            <h6>SOUTHERN PHILIPPINES INSTITUTE OF SCIENCE <br>AND TECHNOLOGY - ANABU CAMPUS</h6>
            
        </div>

            <div class="card">
                <div class="card-body">
                    <div class="card-title">
                        <div class="icon-box">
                            <i class="bi bi-bag-plus-fill me-4 pb-2"></i>
                            <h4>Borrow a Book</h4>
                        </div>
                    </div>

                    <div class="card-subtitle"></div>
                    <div class="card-text"></div>

                    <div class="form-field mt-5">
                        <label for="accessionNo" class="form-label">Accession No. <span class="req">*</span></label>
                        <input type="text" name="accessionNo" id="accessionNo" class="form-control"
                            placeholder="Accession No." required>
                    </div>

                    <div class="form-field">
                        <label for="Author" class="form-label">Book Title <span class="req">*</span></label>
                        <input type="text" name="author" id="author" class="form-control" placeholder="Atomic Habits" required>
                    </div>


                    <div class="form-field">
                        <label for="membershipID" class="form-label">Student ID <span class="req">*</span></label>
                        <input type="text" name="membershipID" id="membershipID" class="form-control"
                            placeholder="202******" required>
                    </div>




                    <div class="addBook">
                        <!-- <i class="bi bi-plus-circle me-3"></i>
                    <label for="quantity">10</label> -->
                        <button class="btn btn-md" type="submit"><i class="bi bi-bag-plus me-2"></i> Borrow
                            Book</button>
                    </div>

                </div>
            </div>

        </form>
    </div>




</body>

</html>