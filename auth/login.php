<?php
// HRIS PT-app/auth/login.php

// Mulai session PHP
session_start();

// Jika user sudah login, arahkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php'); // Arahkan ke dashboard utama
    exit();
}

// Untuk menampilkan pesan error (jika ada) dari proses_login.php
$error_message = '';
if (isset($_SESSION['login_error'])) {
    $error_message = $_SESSION['login_error'];
    unset($_SESSION['login_error']); // Hapus pesan setelah ditampilkan
}

// Tentukan base URL untuk aset
$base_url = 'http://' . $_SERVER['HTTP_HOST'] . str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
$base_url = str_replace('auth/', '', $base_url); // Hapus 'auth/' dari base_url

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem HRIS PT Erlangs">
    <meta name="author" content="">

    <title>HRIS PT Erlangs - Login</title>

    <!-- Favicon -->
    <link rel="icon" href="<?php echo $base_url; ?>img/favicon.ico" type="image/x-icon">

    <!-- Font Awesome -->
    <link href="<?php echo $base_url; ?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?php echo $base_url; ?>css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #2b2d42;
            --secondary-color: #ffffffff;
            --accent-color: #e60800ff;
            --light-color: #f8f9fc;
            --dark-color: #2b2d42;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(10deg, var(--primary-color), var(--secondary-color));
            height: 100vh;
        }
        
        .login-container {
            max-width: 450px;
            margin: auto;
        }
        
        .login-card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            border: none;
        }
        
        .login-header {
            background: var(--primary-color);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }
        
        .login-header h1 {
            font-weight: 600;
            font-size: 1.5rem;
            margin: 0;
        }
        
        .login-body {
            padding: 2.5rem;
            background: white;
        }
        
        .form-control-user {
            border-radius: 50px;
            padding: 1rem 1.5rem;
            border: 1px solid #e0e0e0;
            transition: all 0.3s;
        }
        
        .form-control-user:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
        }
        
        .btn-login {
            background: var(--primary-color);
            border: none;
            border-radius: 50px;
            padding: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            background: var(--primary-color);
            transform: translateY(5px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        /* .login-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .login-logo i {
            color: var(--primary-color);
            font-size: 2.5rem;
        } */
        
        .alert-danger {
            border-radius: 50px;
            padding: 0.75rem 1.25rem;
        }
        
        .login-footer a {
            color: var(--primary-color);
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .login-footer a:hover {
            color: var(--secondary-color);
            text-decoration: none;
        }
        
        .custom-checkbox .custom-control-label::before {
            border-radius: 50%;
        }
        
        .custom-checkbox .custom-control-input:checked~.custom-control-label::before {
            background-color: var(--primary-color);
        }
    </style>
</head>

<body>
    <div class="container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
        <div class="login-container">
            <div class="card login-card">
                <div class="login-header">
                    <div class="login-logo">
                        <!-- <i class="fas fa-hand-holding-heart"></i> -->
                    </div>
                    <h1>SISTEM HRIS PT ERLANGS</h1>
                    <p class="mb-0"></p>
                </div>
                <div class="card-body login-body">
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger text-center" role="alert">
                            <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form class="user" action="proses_login.php" method="POST">
                        <div class="form-group">
                            <label for="username" class="sr-only">Username</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-transparent border-right-0"><i class="fas fa-user text-dark"></i></span>
                                </div>
                                <input type="text" class="form-control form-control-user border-left-0" 
                                    id="username" name="username" placeholder="Masukkan Username..." required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="password" class="sr-only">Password</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-transparent border-right-0"><i class="fas fa-lock text-dark"></i></span>
                                </div>
                                <input type="password" class="form-control form-control-user border-left-0" 
                                    id="password" name="password" placeholder="Password" required>
                            </div>
                        </div>
                        
                        <!-- <div class="form-group">
                            <div class="custom-control custom-checkbox small">
                                <input type="checkbox" class="custom-control-input" id="customCheck" name="remember">
                                <label class="custom-control-label" for="customCheck">Ingat Saya</label>
                            </div>
                        </div> -->
                        
                        <button type="submit" class="btn btn-primary btn-user btn-block btn-login">
                            <i class="fas fa-sign-in-alt mr-2"></i>LOGIN
                        </button>
                    </form>
                    
                    <div class="text-center mt-4 login-footer">
                        <!-- <a class="d-block mb-2" href="forgot-password.html">
                            <i class="fas fa-key mr-1"></i>Lupa Password?
                        </a> -->
                        <a class="d-block" href="register.php">
                            <i class="fas fa-user-plus mr-1"></i>Buat Akun Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="<?php echo $base_url; ?>vendor/jquery/jquery.min.js"></script>
    <script src="<?php echo $base_url; ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo $base_url; ?>vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="<?php echo $base_url; ?>js/sb-admin-2.min.js"></script>

    <script>
        // Animation for form inputs
        $(document).ready(function() {
            $('.form-control-user').focus(function() {
                $(this).parent().find('.input-group-text').css('color', '#e60800ff');
            }).blur(function() {
                $(this).parent().find('.input-group-text').css('color', '#6c757d');
            });
        });
    </script>
</body>
</html>