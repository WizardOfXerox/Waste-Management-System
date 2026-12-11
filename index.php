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
    <link rel="stylesheet" href="login.css">
</head>

<body>

    <div class="icon-box left">
        <img src="waste-mgmt.png" alt="Logo" class="img-fluid">
        <h1>SMART WASTE MANAGEMENT SYSTEM</h1>
    </div>
    <div class="login-register-texts">
        <span>SUPPORT THE ENVIRONMENT BY</span>
        <h1>MANAGING WASTE PROPERLY.</h1>
        <h5>Simple yet effective approach to waste management.</h5>
    </div>
    
    <div class="container">

        <form action="user.php" method="POST">

            <div class="icon-box">
                <img src="waste-mgmt.png" alt="Logo" class="img-fluid">
            </div>
            <h3>LOGIN ACCOUNT</h3>
            
            <div class="input-group mb-4">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" id="email" class="form-control" placeholder="Email" required autocomplete="off">
            </div>

            <div class="input-group mb-5">
                <span class="span input-group-text "><i class="bi bi-lock"></i></span>
                <input type="password" name="pass" id="pass" class="form-control" placeholder="Password" minlength="8" maxlength="20" required autocomplete="off">

                <i class="bi bi-eye-slash log" id="togglePass"></i>
            </div>
            
            <!-- <p class="reset"><a href="reset.php">Forgot your password?</a></span></p> -->
            <button class="btn btn-md btn-login" type="submit">Login</button>

            <footer> <p class="register"></p></footer>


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
        </form>
    </div>


    <script src="View/script.js"></script>

</body>

</html>