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
    <title>About Us | EliteFit Gym</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn about EliteFit Gym - Our mission, values, and the team behind your fitness journey. Discover what makes us different.">
    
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
        /* About Page Specific Styles */
        .about-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        }
        
        .hero-about {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('img/hero-about.jpg');
            background-size: cover;
            background-position: center;
            color: #fff;
            padding: 150px 0;
            text-align: center;
            position: relative;
            margin-bottom: 80px;
        }
        
        .hero-about h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
        }
        
        .hero-about p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }
        
        .about-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            margin-bottom: 40px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .about-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .about-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(145deg, #2a2a72 0%, #4a00e0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: #fff;
            font-size: 32px;
        }
        
        .team-member {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .team-member img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }
        
        .team-member:hover img {
            transform: scale(1.05);
        }
        
        .stats-section {
            background: linear-gradient(145deg, #2a2a72 0%, #4a00e0 100%);
            color: #fff;
            padding: 80px 0;
            margin: 80px 0;
        }
        
        .stat-item {
            text-align: center;
            padding: 20px;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            display: block;
        }
        
        .testimonial-card {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            margin: 20px 0;
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            position: relative;
            padding-left: 30px;
        }
        
        .testimonial-text:before {
            content: '\201C';
            font-family: Georgia, serif;
            font-size: 4rem;
            position: absolute;
            left: -15px;
            top: -15px;
            color: rgba(42, 42, 114, 0.1);
            line-height: 1;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
        }
        
        .testimonial-author img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-right: 15px;
            object-fit: cover;
        }
        
        .author-info h5 {
            margin: 0;
            font-weight: 600;
        }
        
        .author-info p {
            margin: 0;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .cta-section {
            background: linear-gradient(rgba(42, 42, 114, 0.9), rgba(42, 42, 114, 0.9)), url('img/cta-bg.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #fff;
            padding: 100px 0;
            text-align: center;
            position: relative;
        }
        
        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .cta-section p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 40px;
            opacity: 0.9;
        }
        
        .btn-cta {
            background: #fff;
            color: #2a2a72;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            border: 2px solid #fff;
        }
        
        .btn-cta:hover {
            background: transparent;
            color: #fff;
            transform: translateY(-3px);
        }
        
        @media (max-width: 768px) {
            .hero-about {
                padding: 100px 0;
            }
            
            .hero-about h1 {
                font-size: 2.5rem;
            }
            
            .about-card {
                padding: 30px 20px;
            }
            
            .stat-number {
                font-size: 2.5rem;
            }
            
            .cta-section h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
	<!-- Page Preloder -->
	

    <!-- Header Section -->
    <?php include 'include/header.php';?>
    <!-- Header Section end -->

    <!-- Hero Section -->
    <section class="hero-about">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto text-center">
                    <h1 data-aos="fade-up">Transform Your Life With EliteFit</h1>
                    <p class="lead" data-aos="fade-up" data-aos-delay="100">We're more than just a gym - we're a community dedicated to helping you achieve your fitness goals and live your healthiest life.</p>
                    <a href="#pricing" class="btn btn-primary btn-lg mt-3" data-aos="fade-up" data-aos-delay="200">Join Us Today</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title" data-aos="fade-up">Our Story</h2>
                    <div class="divider mx-auto" data-aos="fade-up"></div>
                    <p class="lead" data-aos="fade-up">Founded in 2015, EliteFit Gym has grown from a small local fitness center to one of the most respected gyms in the region. Our mission is to make fitness accessible, enjoyable, and effective for everyone.</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="about-card h-100">
                        <div class="about-icon">
                            <i class="fas fa-dumbbell"></i>
                        </div>
                        <h3>World-Class Equipment</h3>
                        <p>Our facilities are equipped with the latest fitness technology and equipment from leading brands to support your fitness journey.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="about-card h-100">
                        <div class="about-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Expert Trainers</h3>
                        <p>Our certified trainers are passionate about helping you achieve your goals with personalized workout and nutrition plans.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="about-card h-100">
                        <div class="about-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <h3>Holistic Approach</h3>
                        <p>We believe in a balanced approach to fitness that includes strength, flexibility, nutrition, and mental wellbeing.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4 mb-md-0" data-aos="fade-up">
                    <span class="stat-number">5000+</span>
                    <p>Members</p>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="100">
                    <span class="stat-number">50+</span>
                    <p>Expert Trainers</p>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
                    <span class="stat-number">100+</span>
                    <p>Weekly Classes</p>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
                    <span class="stat-number">24/7</span>
                    <p>Facility Access</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title" data-aos="fade-up">Meet Our Expert Trainers</h2>
                    <div class="divider mx-auto" data-aos="fade-up"></div>
                    <p data-aos="fade-up">Our team of certified professionals is here to guide and motivate you every step of the way.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="team-member">
                        <img src="img/trainer-1.jpg" alt="Trainer" class="img-fluid">
                        <h4>Michael Johnson</h4>
                        <p class="text-muted">Head Trainer & Nutritionist</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="team-member">
                        <img src="img/trainer-2.jpg" alt="Trainer" class="img-fluid">
                        <h4>Sarah Williams</h4>
                        <p class="text-muted">Yoga & Pilates Instructor</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="team-member">
                        <img src="img/trainer-3.jpg" alt="Trainer" class="img-fluid">
                        <h4>David Chen</h4>
                        <p class="text-muted">Strength & Conditioning Coach</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title" data-aos="fade-up">What Our Members Say</h2>
                    <div class="divider mx-auto" data-aos="fade-up"></div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4" data-aos="fade-up">
                    <div class="testimonial-card">
                        <p class="testimonial-text">Joining EliteFit was the best decision I've made for my health. The trainers are incredibly supportive and the community is amazing!</p>
                        <div class="testimonial-author">
                            <img src="img/testimonial-1.jpg" alt="Member">
                            <div class="author-info">
                                <h5>Jennifer K.</h5>
                                <p>Member since 2020</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="testimonial-card">
                        <p class="testimonial-text">The variety of classes keeps me motivated, and I've made so many friends here. It's more than a gym, it's a family.</p>
                        <div class="testimonial-author">
                            <img src="img/testimonial-2.jpg" alt="Member">
                            <div class="author-info">
                                <h5>Robert M.</h5>
                                <p>Member since 2019</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h2 data-aos="fade-up">Ready to Start Your Fitness Journey?</h2>
                    <p data-aos="fade-up" data-aos-delay="100">Join EliteFit today and take the first step towards a healthier, stronger you. We offer flexible membership plans to fit every lifestyle and budget.</p>
                    <a href="registration.php" class="btn-cta" data-aos="fade-up" data-aos-delay="200">Join Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <?php include 'include/footer.php'; ?>
    <!-- Footer Section end -->

    <div class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        // Initialize AOS Animation
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Back to top button
        const backToTopButton = document.querySelector('.back-to-top');
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('show');
            } else {
                backToTopButton.classList.remove('show');
            }
        });

        backToTopButton.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Navbar background on scroll
        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
