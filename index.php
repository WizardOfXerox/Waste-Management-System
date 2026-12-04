<<<<<<< HEAD
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="View/login.css">
    <?php
    session_start();
    session_destroy();

    ?>
</head>

<body>

    <div class="icon-box left">
        <img src="View/SPIST_logo.jpg" alt="Logo" class="img-fluid">
        <h1>SOUTHERN PHILIPPINES INSTITUTE OF SCIENCE AND TECHNOLOGY - ANABU CAMPUS</h1>
    </div>
    <div class="login-register-texts">
        <span>WELCOME TO</span>
        <h1>SPIST - LIBRARY SYSTEM </h1>
        <h5>Borrow, return, and manage books effortlessly. </h5>
    </div>
    
    <div class="container">

        <form action="Controller/loginController.php" method="POST">

            <div class="icon-box">
                <img src="View/SPIST_logo.jpg" alt="Logo" class="img-fluid">
            </div>
            <h3>LOGIN ACCOUNT</h3>
            
            <div class="input-group mb-4">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
            </div>

            <div class="input-group mb-5">
                <span class="span input-group-text "><i class="bi bi-lock"></i></span>
                <input type="password" name="pass" id="pass" class="form-control" placeholder="Password" minlength="8" maxlength="20" required>

                <i class="bi bi-eye-slash log" id="togglePass"></i>
            </div>
            
            <!-- <p class="reset"><a href="reset.php">Forgot your password?</a></span></p> -->
            <button class="btn btn-md btn-login" type="submit">Login</button>

            <footer> <p class="register">Don't have an account yet? <a href="register.php">Register</a></p></footer>


            <div class="modal fade" id="modal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: rgba(160, 20, 20, 0.95);">
                            <i class="bi bi-exclamation-diamond-fill me-2 text-white"></i>
                            <h5 style="color: white;">Login Error</h5>
                        </div>
                        <div class="modal-body"
                            style="text-align: center; background-color:  white; color: rgba(226, 11, 11, 0.952);"
                            id="message">

                        </div>
                        <form>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger pe-5 ps-5" data-bs-dismiss="modal">OK</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modalSuccess" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5>Login</h5>
                        </div>
                        <div class="modal-body" style="text-align: center; background-color: white; color: #1a5c2a;"
                            id="messageSuccess">

                        </div>
                        <form>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php if (isset($_GET['msg'])):
                if ($_GET['msg'] && $_GET['msg'] == "failed"): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            document.getElementById("message").innerHTML = "Incorrect email or password, please try again!";
                            const el = document.getElementById('modal');

                            if (!el) return;
                            const modal = new bootstrap.Modal(el);
                            modal.show();
                        });
                    </script>
                <?php endif; endif; ?>

            <?php if (isset($_GET['msg'])):
                if ($_GET['msg'] && $_GET['msg'] == "success"): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            document.getElementById("messageSuccess").innerHTML = "Account successfully created!";
                            const el = document.getElementById('modalSuccess');

                            if (!el) return;
                            const modal = new bootstrap.Modal(el);
                            modal.show();
                        });
                    </script>
                <?php endif; endif; ?>

            <?php if (isset($_GET['msg'])):
                if ($_GET['msg'] && $_GET['msg'] == "denied"): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            document.getElementById("message").innerHTML = "Access denied";
                            const el = document.getElementById('modal');

                            if (!el) return;
                            const modal = new bootstrap.Modal(el);
                            modal.show();
                        });
                    </script>
                <?php endif; endif; ?>
        </form>
    </div>


    <script src="View/script.js"></script>

</body>

=======
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="View/login.css">
    <?php
    session_start();
    session_destroy();

    ?>
</head>

<body>

    <div class="icon-box left">
        <img src="View/SPIST_logo.jpg" alt="Logo" class="img-fluid">
        <h1>SOUTHERN PHILIPPINES INSTITUTE OF SCIENCE AND TECHNOLOGY - ANABU CAMPUS</h1>
    </div>
    <div class="login-register-texts">
        <span>WELCOME TO</span>
        <h1>SPIST - LIBRARY SYSTEM </h1>
        <h5>Borrow, return, and manage books effortlessly. </h5>
    </div>
    
    <div class="container">

        <form action="Controller/loginController.php" method="POST">

            <div class="icon-box">
                <img src="View/SPIST_logo.jpg" alt="Logo" class="img-fluid">
            </div>
            <h3>LOGIN ACCOUNT</h3>
            
            <div class="input-group mb-4">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" id="email" class="form-control" placeholder="Email" required>
            </div>

            <div class="input-group mb-5">
                <span class="span input-group-text "><i class="bi bi-lock"></i></span>
                <input type="password" name="pass" id="pass" class="form-control" placeholder="Password" minlength="8" maxlength="20" required>

                <i class="bi bi-eye-slash log" id="togglePass"></i>
            </div>
            
            <!-- <p class="reset"><a href="reset.php">Forgot your password?</a></span></p> -->
            <button class="btn btn-md btn-login" type="submit">Login</button>

            <footer> <p class="register">Don't have an account yet? <a href="register.php">Register</a></p></footer>


            <div class="modal fade" id="modal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: rgba(160, 20, 20, 0.95);">
                            <i class="bi bi-exclamation-diamond-fill me-2 text-white"></i>
                            <h5 style="color: white;">Login Error</h5>
                        </div>
                        <div class="modal-body"
                            style="text-align: center; background-color:  white; color: rgba(226, 11, 11, 0.952);"
                            id="message">

                        </div>
                        <form>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger pe-5 ps-5" data-bs-dismiss="modal">OK</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modalSuccess" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5>Login</h5>
                        </div>
                        <div class="modal-body" style="text-align: center; background-color: white; color: #1a5c2a;"
                            id="messageSuccess">

                        </div>
                        <form>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php if (isset($_GET['msg'])):
                if ($_GET['msg'] && $_GET['msg'] == "failed"): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            document.getElementById("message").innerHTML = "Incorrect email or password, please try again!";
                            const el = document.getElementById('modal');

                            if (!el) return;
                            const modal = new bootstrap.Modal(el);
                            modal.show();
                        });
                    </script>
                <?php endif; endif; ?>

            <?php if (isset($_GET['msg'])):
                if ($_GET['msg'] && $_GET['msg'] == "success"): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            document.getElementById("messageSuccess").innerHTML = "Account successfully created!";
                            const el = document.getElementById('modalSuccess');

                            if (!el) return;
                            const modal = new bootstrap.Modal(el);
                            modal.show();
                        });
                    </script>
                <?php endif; endif; ?>

            <?php if (isset($_GET['msg'])):
                if ($_GET['msg'] && $_GET['msg'] == "denied"): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            document.getElementById("message").innerHTML = "Access denied";
                            const el = document.getElementById('modal');

                            if (!el) return;
                            const modal = new bootstrap.Modal(el);
                            modal.show();
                        });
                    </script>
                <?php endif; endif; ?>
        </form>
    </div>


    <script src="View/script.js"></script>

</body>

>>>>>>> 7e4370b014a22f39e145f371392d6bf096396bf2
</html>