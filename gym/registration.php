<?php
error_reporting(0);
require_once('include/config.php');

if(isset($_POST['submit']))
{ 
$fname=$_POST['fname'];
$lname=$_POST['lname'];
$mobile=$_POST['mobile'];
$email=$_POST['email'];
$state=$_POST['state'];
$city=$_POST['city'];
$Password=$_POST['password'];
$pass=md5($Password);
$RepeatPassword = $_POST['RepeatPassword'];

// Email id Already Exit

$usermatch=$dbh->prepare("SELECT mobile,email FROM tbluser WHERE (email=:usreml || mobile=:mblenmbr)");
$usermatch->execute(array(':usreml'=>$email,':mblenmbr'=>$mobile)); 
while($row=$usermatch->fetch(PDO::FETCH_ASSOC))
{
$usrdbeml= $row['email'];
$usrdbmble=$row['mobile'];
}


if(empty($fname))
{
  $nameerror="Please Enter First Name";
}

 else if(empty($mobile))
 {
 $mobileerror="Please Enter Mobile No";
 }

 else if(empty($email))
 {
 $emailerror="Please Enter Email";
 }

else if($email==$usrdbeml || $mobile==$usrdbmble)
 {
  $error="Email Id or Mobile Number Already Exists!";
 }
  else if($Password=="" || $RepeatPassword=="")
 {
    
   $error="Password And Confirm Password Not Empty!";
 
 }
 else if($_POST['password'] != $_POST['RepeatPassword'])
 {
  
   $error="Password And Confirm Password Not Matched";
 }

 
else{
$sql="INSERT INTO tbluser (fname,lname,email,mobile,state,city,password) Values(:fname,:lname,:email,:mobile,:state,:city,:Password)";

$query = $dbh -> prepare($sql);
$query->bindParam(':fname',$fname,PDO::PARAM_STR);
$query->bindParam(':lname',$lname,PDO::PARAM_STR);
$query->bindParam(':email',$email,PDO::PARAM_STR);
$query->bindParam(':mobile',$mobile,PDO::PARAM_STR);
$query->bindParam(':state',$state,PDO::PARAM_STR);
$query->bindParam(':city',$city,PDO::PARAM_STR);
$query->bindParam(':Password',$pass,PDO::PARAM_STR);

$query -> execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId>0)
{
echo "<script>alert('Registration successfull. Please login');</script>";
echo "<script> window.location.href='login.php';</script>";
}
else 
{
$error ="Registration Not successfully";
 }
}
 }
 
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Account - EliteFit Gym</title>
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
        .register-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 60px 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        }
        
        .register-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
            border: none;
        }
        
        .register-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .register-illustration {
            background: linear-gradient(145deg, #2a2a72 0%, #4a00e0 100%);
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }
        
        .register-illustration img {
            max-width: 80%;
            margin-bottom: 20px;
        }
        
        .register-form {
            padding: 40px;
        }
        
        .form-control, .form-select {
            height: 50px;
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #e1e5ee;
            transition: all 0.3s;
            margin-bottom: 1rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #2a2a72;
            box-shadow: 0 0 0 0.25rem rgba(42, 42, 114, 0.25);
        }
        
        .btn-register {
            background: linear-gradient(145deg, #2a2a72 0%, #4a00e0 100%);
            border: none;
            height: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(42, 42, 114, 0.3);
        }
        
        .input-group-text {
            background-color: #f8f9fa;
            border: 1px solid #e1e5ee;
            border-right: none;
        }
        
        .password-strength {
            height: 4px;
            background: #e9ecef;
            margin-top: 5px;
            border-radius: 2px;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: width 0.3s ease;
        }
        
        .form-text {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .invalid-feedback {
            display: block;
            margin-top: -0.5rem;
            margin-bottom: 1rem;
        }
        
        .form-check-input:checked {
            background-color: #2a2a72;
            border-color: #2a2a72;
        }
    </style>
</head>
<body>
    <!-- Page Preloder -->
    

    <!-- Header Section -->
    <?php include 'include/header.php';?>
    <!-- Header Section end -->
    
    <!-- Register Section -->
    <section class="register-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="register-card">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="register-illustration">
                                    <img src="img/register-illustration.png" alt="Register Illustration">
                                    <h2>Create Your Account</h2>
                                    <p>Already have an account? <a href="login.php">Login</a></p>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="register-form">
                                    <?php if($error){?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-circle me-2"></i>
                                            <strong>Error:</strong> <?php echo htmlentities($error); ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    <?php } ?>
                                    
                                    <?php if($succmsg){?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle me-2"></i>
                                            <strong>Success:</strong> <?php echo htmlentities($succmsg); ?>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    <?php } ?>
                                    
                                    <form class="needs-validation" method="post" novalidate>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label for="fname" class="form-label">First Name <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                                    <input type="text" class="form-control" id="fname" name="fname" placeholder="Enter your first name" value="<?php echo htmlspecialchars($fname); ?>" required>
                                                    <div class="invalid-feedback">Please enter your first name.</div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="lname" class="form-label">Last Name <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                                    <input type="text" class="form-control" id="lname" name="lname" placeholder="Enter your last name" value="<?php echo htmlspecialchars($lname); ?>" required>
                                                    <div class="invalid-feedback">Please enter your last name.</div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($email); ?>" required>
                                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="mobile" class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light">+1</span>
                                                    <input type="tel" class="form-control" id="mobile" name="mobile" placeholder="Enter your mobile number" maxlength="10" value="<?php echo htmlspecialchars($mobile); ?>" required>
                                                    <div class="invalid-feedback">Please enter a valid 10-digit mobile number.</div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="state" class="form-label">State <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-map-marker-alt"></i></span>
                                                    <select class="form-select" id="state" name="state" required>
                                                        <option value="" disabled selected>Select your state</option>
                                                        <option value="AL" <?php echo ($state == 'AL') ? 'selected' : ''; ?>>Alabama</option>
                                                        <option value="AK" <?php echo ($state == 'AK') ? 'selected' : ''; ?>>Alaska</option>
                                                        <!-- Add more states as needed -->
                                                    </select>
                                                    <div class="invalid-feedback">Please select your state.</div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-city"></i></span>
                                                    <input type="text" class="form-control" id="city" name="city" placeholder="Enter your city" value="<?php echo htmlspecialchars($city); ?>" required>
                                                    <div class="invalid-feedback">Please enter your city.</div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                                    <input type="password" class="form-control" id="password" name="password" placeholder="Create a password" required>
                                                    <button class="btn btn-outline-secondary toggle-password" type="button">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <div class="invalid-feedback">Please create a password.</div>
                                                </div>
                                                <div class="password-strength mt-2">
                                                    <div class="progress" style="height: 5px;">
                                                        <div id="password-strength-bar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                    <small id="password-strength-text" class="form-text">Password strength: <span>Weak</span></small>
                                                </div>
                                                <div class="form-text">Use 8 or more characters with a mix of letters, numbers & symbols.</div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <label for="RepeatPassword" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-lock"></i></span>
                                                    <input type="password" class="form-control" id="RepeatPassword" name="RepeatPassword" placeholder="Confirm your password" required>
                                                    <button class="btn btn-outline-secondary toggle-password" type="button">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <div class="invalid-feedback">Passwords do not match.</div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12 mt-4">
                                                <div class="form-check mb-3">
                                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                                    <label class="form-check-label" for="terms">
                                                        I agree to the <a href="#" class="text-primary">Terms of Service</a> and <a href="#" class="text-primary">Privacy Policy</a>
                                                    </label>
                                                    <div class="invalid-feedback">You must agree to the terms and conditions.</div>
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary btn-lg w-100" name="submit">
                                                    <i class="fas fa-user-plus me-2"></i> Create Account
                                                </button>
                                                
                                                <div class="text-center mt-3">
                                                    <p class="mb-0">Already have an account? <a href="login.php" class="text-primary fw-semibold">Sign in</a></p>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Register Section end -->

    <!-- Footer Section -->
    <?php include 'include/footer.php'; ?>
    <!-- Footer Section end -->
    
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
        
        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('password-strength-bar');
        const strengthText = document.getElementById('password-strength-text');
        
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const strength = calculatePasswordStrength(this.value);
                updateStrengthIndicator(strength);
            });
        }
        
        function calculatePasswordStrength(password) {
            let strength = 0;
            
            // Length check
            if (password.length >= 8) strength += 25;
            
            // Contains numbers
            if (/\d/.test(password)) strength += 25;
            
            // Contains lowercase and uppercase
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength += 25;
            
            // Contains special characters
            if (/[^A-Za-z0-9]/.test(password)) strength += 25;
            
            return strength;
        }
        
        function updateStrengthIndicator(strength) {
            if (!strengthBar) return;
            
            let color = '#dc3545'; // Red
            let text = 'Weak';
            
            if (strength >= 75) {
                color = '#28a745'; // Green
                text = 'Strong';
            } else if (strength >= 50) {
                color = '#ffc107'; // Yellow
                text = 'Moderate';
            } else if (strength >= 25) {
                color = '#fd7e14'; // Orange
                text = 'Fair';
            }
            
            strengthBar.style.width = strength + '%';
            strengthBar.style.backgroundColor = color;
            
            if (strengthText) {
                strengthText.textContent = text;
                strengthText.style.color = color;
            }
        }
        
        // Confirm password validation
        const confirmPassword = document.getElementById('RepeatPassword');
        
        if (confirmPassword) {
            confirmPassword.addEventListener('input', function() {
                const password = document.getElementById('password').value;
                const confirm = this.value;
                
                if (confirm !== password) {
                    this.setCustomValidity('Passwords do not match');
                } else {
                    this.setCustomValidity('');
                }
            });
        }
        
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