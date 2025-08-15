<?php 
session_start();
error_reporting(0);
include 'include/config.php';
$uid=$_SESSION['uid'];

if(isset($_POST['submit']))
{ 
$pid=$_POST['pid'];


$sql="INSERT INTO tblbooking (package_id,userid) Values(:pid,:uid)";

$query = $dbh -> prepare($sql);
$query->bindParam(':pid',$pid,PDO::PARAM_STR);
$query->bindParam(':uid',$uid,PDO::PARAM_STR);
$query -> execute();
echo "<script>alert('Package has been booked.');</script>";
echo "<script>window.location.href='booking-history.php'</script>";

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>EliteFit Gym - Transform Your Body, Transform Your Life</title>
    <meta charset="UTF-8">
    <meta name="description" content="Premium Gym Management System - Join us for professional training and fitness programs">
    <meta name="keywords" content="gym, fitness, workout, training, health">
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

</head>
<body>
	<!-- Page Preloder -->
	

	<!-- Header Section -->
	<?php include 'include/header.php';?>
	<!-- Header Section end -->

	

	                                                                              
	<!-- Page top Section -->
	<!-- Hero Section -->
<section class="page-top-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h1 data-aos="fade-up">Transform Your Body, Transform Your Life</h1>
                <p class="lead" data-aos="fade-up" data-aos-delay="100">Join our premium fitness programs and start your journey to a healthier you today!</p>
                <a href="#pricing" class="btn btn-primary btn-lg mt-3" data-aos="fade-up" data-aos-delay="200">Get Started</a>
            </div>
        </div>
    </div>
</section>



	<!-- Pricing Section -->
	<!-- Features Section -->
<section class="features-section py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-title">Why Choose Us?</h2>
                <p class="lead">We offer the best fitness experience with state-of-the-art equipment and professional trainers</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="feature-box p-4 text-center h-100">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-dumbbell fa-3x text-primary"></i>
                    </div>
                    <h4>Modern Equipment</h4>
                    <p>Top-of-the-line fitness equipment for all your workout needs.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-box p-4 text-center h-100">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-user-tie fa-3x text-primary"></i>
                    </div>
                    <h4>Expert Trainers</h4>
                    <p>Certified professionals to guide you through your fitness journey.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-box p-4 text-center h-100">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-heartbeat fa-3x text-primary"></i>
                    </div>
                    <h4>Personalized Plans</h4>
                    <p>Custom workout and nutrition plans tailored to your goals.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="pricing-section py-5">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2>Our Membership Plans</h2>
            <p>Choose the perfect plan that fits your fitness goals and lifestyle</p>
        </div>
        <div class="row g-4">
				        <?php 

$sql ="SELECT id, category, titlename, PackageType, PackageDuratiobn, Price, uploadphoto, Description, create_date from tbladdpackage";
$query= $dbh -> prepare($sql);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query -> rowCount() > 0)
{
foreach($results as $result)
{
?>
				<div class="col-lg-4 col-md-6">
                <div class="pricing-item">
                    <div class="pi-top">
                        <h4><?php echo $result->titlename;?></h4>
                    </div>
                    <div class="pi-price">
                        <h3>$<?php echo htmlentities($result->Price);?></h3>
                        <p><?php echo $result->PackageDuratiobn;?></p>
                    </div>
                    <ul class="list-unstyled">
                        <?php 
                        // Convert description string to array and display as list items
                        $features = explode("\n", $result->Description);
                        foreach($features as $feature) {
                            if(trim($feature) != '') {
                                echo '<li>' . htmlspecialchars(trim($feature)) . '</li>';
                            }
                        }
                        ?>
                    </ul>
                    <?php if(strlen($_SESSION['uid'])==0): ?>
                        <a href="login.php" class="btn btn-primary w-100">Join Now</a>
                    <?php else: ?>
                        <form method='post' class="w-100">
                            <input type='hidden' name='pid' value='<?php echo htmlentities($result->id);?>'>
                            <button type='submit' name='submit' class='btn btn-primary w-100' 
                                onclick="return confirm('Are you sure you want to book the <?php echo addslashes($result->titlename); ?> package?');">
                                Book Now
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
				<?php  $cnt=$cnt+1; } } ?>
			</div>
		</div>
	</section>
	

	<!-- Footer Section -->
	<?php include 'include/footer.php'; ?>
	<!-- Footer Section end -->

	<div class="back-to-top"><img src="img/icons/up-arrow.png" alt=""></div>

	<!-- Search model end -->

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Initialize AOS animation
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
        
        // Add smooth scrolling to all links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Add navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>

    <!-- Footer Section 
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5>About EliteFit</h5>
                    <p>We are dedicated to helping you achieve your fitness goals with state-of-the-art facilities and expert guidance.</p>
                </div>
                <div class="col-lg-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">Home</a></li>
                        <li><a href="#pricing" class="text-white text-decoration-none">Memberships</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Classes</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5>Contact Info</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i> 123 Fitness St, City, Country</p>
                    <p><i class="fas fa-phone me-2"></i> +1 234 567 890</p>
                    <p><i class="fas fa-envelope me-2"></i> info@elitefit.com</p>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> EliteFit Gym. All rights reserved.</p>
            </div>
        </div>
    </footer>-->
</body>
</html>
