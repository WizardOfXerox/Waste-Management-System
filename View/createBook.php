<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="libraryAdd.css">

</head>

<body>
        
    <div class="login-register-texts">
        <span>WELCOME TO</span>
        <h1>SPIST - LIBRARY SYSTEM </h1>
        <h5>Borrow, return, and manage books effortlessly. </h5>
    </div>

    <div class="container">
        <form action="../Controller/insertBook.php" method="POST">
            <?php 
                session_start();

                if ($_SESSION['accountType'] == "Admin") {
                    echo '<a href="../View/superAdmin.php" aria-label="Return to super admin page">
                            <i class="bi bi-x-lg"></i>
                        </a>';
                } else {
                    echo '<a href="../View/facultyDash.php" aria-label="Return to staff page">
                            <i class="bi bi-x-lg"></i>
                        </a>';
                } ?>

        <div class="header">
            <img src="../View/SPIST_logo.jpg" alt="SPIST_logo">
            <h6>SOUTHERN PHILIPPINES INSTITUTE OF SCIENCE <br>AND TECHNOLOGY - ANABU CAMPUS</h6>
            
        </div>

            <div class="card">
                <div class="card-body">
                    <div class="card-title">
                        <div class="icon-box">
                            <i class="bi bi-book-half me-4 pb-2"></i>
                            <h4>Add Book</h4>
                        </div>
                    </div>

                    <div class="card-subtitle"></div>
                    <div class="card-text"></div>


                    <div class="form-field">
                        <label for="callNo" class="form-label">Call Number <span class="req">*</span></label>
                        <input type="text" name="callNo" id="callNo" class="form-control" placeholder="Call Number" required>
                    </div>

                    <div class="form-field">
                        <label for="Title" class="form-label">Book Title <span class="req">*</span></label>
                        <input type="text" name="title" id="title" class="form-control" placeholder="Title" required>
                    </div>


                    <div class="form-field">
                        <label for="Author" class="form-label">Author <span class="req">*</span></label>
                        <input type="text" name="author" id="author" class="form-control" placeholder="Author" required>
                    </div>

                    <div class="form-field">
                        <label for="Copyright" class="form-label">Copyright <span class="req">*</span></label>
                        <input type="text" name="copyright" id="copyright" class="form-control" placeholder="Copyright"
                            required>
                    </div>

                    <div class="form-field">
                        <label for="Publisher" class="form-label">Publisher <span class="req">*</span></label>
                        <input type="text" name="publisher" id="publisher" class="form-control" placeholder="Publisher"
                            required>
                    </div>


                    <div class="addBook">
                        <!-- <i class="bi bi-plus-circle me-3"></i>
                    <label for="quantity">10</label> -->
                        <button class="btn btn-md" type="submit"><i class="bi bi-plus-lg me-2"></i> Add a
                            book</button>
                    </div>

                </div>
            </div>

        </form>
    </div>




</body>

</html>