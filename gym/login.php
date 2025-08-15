
<?php
session_start();
error_reporting(0);
require_once('include/config.php');
$msg = ""; 
if(isset($_POST['submit'])) {
  $email = trim($_POST['email']);
  $password = md5(($_POST['password']));
  if($email != "" && $password != "") {
    try {
      $query = "select id, fname, lname, email, mobile, password, address, create_date from tbluser where email=:email and password=:password";
      $stmt = $dbh->prepare($query);
      $stmt->bindParam('email', $email, PDO::PARAM_STR);
      $stmt->bindValue('password', $password, PDO::PARAM_STR);
      $stmt->execute();
      $count = $stmt->rowCount();
      $row   = $stmt->fetch(PDO::FETCH_ASSOC);
      if($count == 1 && !empty($row)) {
        /******************** Your code ***********************/
        $_SESSION['uid']   = $row['id'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['name'] = $row['fname'];
       header("location: index.php");
      } else {
        $msg = "Invalid username and password!";
      }
    } catch (PDOException $e) {
      echo "Error : ".$e->getMessage();
    }
  } else {
    $msg = "Both fields are required!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - EliteFit Gym</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Favicon -->
    <link rel="icon" href="img/favicon.ico">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="css/modern-style.css">
    
    <style>
        .login-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 60px 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        }
        
        .login-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
            border: none;
        }
        
        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .login-illustration {
            background: linear-gradient(145deg, #2a2a72 0%, #4a00e0 100%);
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }
        
        .login-illustration img {
            max-width: 80%;
            margin-bottom: 20px;
        }
        
        .login-form {
            padding: 40px;
        }
        
        .form-control {
            height: 50px;
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #e1e5ee;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #2a2a72;
            box-shadow: 0 0 0 0.25rem rgba(42, 42, 114, 0.25);
        }
        
        .btn-login {
            background: linear-gradient(145deg, #2a2a72 0%, #4a00e0 100%);
            border: none;
            height: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(42, 42, 114, 0.3);
        }
        
        .social-login {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.3s;
        }
        
        .social-btn:hover {
            transform: translateY(-3px);
        }
        
        .fb-btn { background: #3b5998; }
        .google-btn { background: #db4437; }
        .twitter-btn { background: #1da1f2; }
    </style>
</head>
<body>
    <!-- Header Section -->
    <?php include 'include/header.php'; ?>
    
    <!-- Login Section -->
    <section class="login-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="login-card" data-aos="fade-up">
                        <div class="row g-0">
                            <!-- Login Illustration -->
                            <div class="col-lg-6 d-none d-lg-block">
                                <div class="login-illustration h-100">
                                    <img src="https://via.placeholder.com/400x400/f8f9fa/2a2a72?text=EliteFit" alt="Fitness" class="img-fluid">
                                    <h3 class="mt-4">Welcome Back!</h3>
                                    <p class="mb-0">Login to access your fitness journey and track your progress.</p>
                                </div>
                            </div>
                            
                            <!-- Login Form -->
                            <div class="col-lg-6">
                                <div class="login-form">
                                    <div class="text-center mb-5">
                                        <h2 class="fw-bold">Member Login</h2>
                                        <p class="text-muted">Sign in to continue to your account</p>
                                    </div>

                                    <?php if(isset($msg) && $msg): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <?php echo htmlspecialchars($msg); ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <form method="post" class="needs-validation" novalidate>
                                        <div class="mb-4">
                                            <label for="email" class="form-label fw-medium">Email Address</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0">
                                                    <i class="fas fa-envelope text-muted"></i>
                                                </span>
                                                <input type="email" class="form-control ps-2" id="email" name="email" placeholder="Enter your email" required>
                                                <div class="invalid-feedback">
                                                    Please enter a valid email address.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label for="password" class="form-label fw-medium">Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0">
                                                    <i class="fas fa-lock text-muted"></i>
                                                </span>
                                                <input type="password" class="form-control ps-2" id="password" name="password" placeholder="Enter your password" required>
                                                <div class="invalid-feedback">
                                                    Please enter a valid password.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="submit" id="submit" name="submit" value="Login" class="site-btn sb-gradient">
                                            </div>
                                            <div class="col-md-6">
                                                <a href="registration.php" class="site-btn sb-gradient">Registration</a>
                                            </div>
                                        </div>
                                    </form>
                                    
                                    <!-- Forgot Password Link -->
                                    <div class="text-center mt-4">
                                        <a href="forgot-password.php" class="text-decoration-none">Forgot your password?</a>
                                    </div>
                                    
                                    <!-- Social Login Options -->
                                    <div class="social-login">
                                        <p class="text-center text-muted my-3">Or sign in with</p>
                                        <div class="d-flex justify-content-center gap-3">
                                            <a href="#" class="social-btn fb-btn">
                                                <i class="fab fa-facebook-f"></i>
                                            </a>
                                            <a href="#" class="social-btn google-btn">
                                                <i class="fab fa-google"></i>
                                            </a>
                                            <a href="#" class="social-btn twitter-btn">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                        </div>
                                    </div>
                                    
                                    <!-- Registration Link -->
                                    <div class="text-center mt-4">
                                        <p class="mb-0">Don't have an account? <a href="registration.php" class="text-primary fw-medium">Sign up</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'include/footer.php'; ?>
    
    <!-- Back to Top Button -->
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="js/main.js"></script>
    
    <script>
        // Initialize AOS animation
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
        
        // Form validation
        (function () {
            'use strict'
            
            // Fetch the form we want to apply custom Bootstrap validation styles to
            var form = document.querySelector('.needs-validation')
            
            // Prevent submission if form is invalid
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                
                form.classList.add('was-validated')
            }, false)
        })()
        
        // Back to top button
        $(window).scroll(function() {
            if ($(this).scrollTop() > 300) {
                $('.back-to-top').fadeIn('slow');
            } else {
                $('.back-to-top').fadeOut('slow');
            }
        });
        
        $('.back-to-top').click(function(e) {
            e.preventDefault();
            $('html, body').animate({scrollTop: 0}, 800, 'easeInOutExpo');
            return false;
        });
    </script>
</body>
</html>
