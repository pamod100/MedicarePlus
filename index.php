<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicare Plus Hospital</title>

    <script src="https://kit.fontawesome.com/c1df782baf.js"></script>
    
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    <link rel="icon" href="images/logo.png" type="image/png">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="top-header">
        <div class="top-bar">
            <div class="top-left">
                <span>24/7 Hotline: <a href="tel:+94771234567" class="phone-link">+94 77 123 4567</a></span>
            </div>
            <div class="top-right">
                <a href="online_payments.php" class="top-link">Online Payments</a>
                <a href="admin_login.php" class="top-link">Only Admin</a>
            </div>
        </div>

        <div class="main-header">
            <div class="logo">
                <img src="images/medicareLogo.png" alt="Medicare Plus Logo">
            </div>

            <button class="mobile-nav-toggle" aria-controls="main-nav" aria-expanded="false">
                <span class="sr-only">Menu</span> <i class="fas fa-bars" aria-hidden="true"></i>
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>

            <nav class="main-nav" id="main-nav">
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Care & Services</a></li>
                    <li><a href="#doctors">Doctors</a></li>
                    <li><a href="#contact">Contact</a></li>
                    <li><a href="#location">Location</a></li>
                    <li><a href="#Reviews">Patient Reviews</a></li>
                    <li class="mobile-nav-btn"><a class="appointment-btn" href="appointment.php">Doctor Appointments</a></li>
                </ul>
            </nav>

            <div class="search-area">
                <a class="appointment-btn" href="appointment.php">Doctor Appointments</a>
            </div>
        </div>
    </header>

   <div id="home" class="main-home">
    <div class="home">
        <div class="home-left-content">
            <span>Welcome to medicare hospital</span>
            <h2>We take care our<br> Patients Health.</h2>
            <p class="lorem">MediCare Health is Sri Lanka’s leading group of private hospitals & diagnostic
                facilities counting 4
                decades of excellence in healthcare.</p>

            <div class="home-btn">
                <a class="homebtnsec" href="registration.php">Patient Portal</a>
            </div>
        </div>

        <div class="home-right-content">
            <div class="slideshow-container">
                <img src="images/1slide.jpg" class="slide" alt="Medical team">
                <img src="images/2slide.jpg" class="slide" alt="Hospital service">
                <img src="images/3slide.jpg" class="slide" alt="Patient care">
            </div>
        </div>
        </div>
</div>

    <section class="technology">
        <div class="main-technology">

            <div class="inner-technology">
                <span class="overlay"></span>
                <div class="content">
                    <i class="fi fi-tr-hands-heart"></i>
                    <h2>Quality & Safety</h2>
                    <p>Our hospital utilizes state of the art technology and employs true experts.</p>
                </div>
            </div>

            <div class="inner-technology">
                <span class="overlay"></span>
                <div class="content">
                    <i class="fi fi-rr-doctor"></i>
                    <h2>Expert Doctors</h2>
                    <p>Our doctors provide high-quality and safe care to all patients.</p>
                </div>
            </div>

            <div class="inner-technology">
                <span class="overlay"></span>
                <div class="content">
                    <i class="fi fi-tr-user-md"></i>
                    <h2>Advanced Equipment</h2>
                    <p>We use the most advanced medical tools for treatment and diagnosis.</p>
                </div>
            </div>

        </div>
    </section>


    <div class="main-about" id="about">
        <div class="about-heading">About Us</div>
        <div class="inner-main-about">
            <div class="about-inner-content-left">
                <img src="images/about1.png" alt="">
            </div>

            <div class="about-inner-content">
                <div class="about-right-content">
                    <h2>Your Health is Our Priority.</h2>
                    <p>
                        We offer the most comprehensive medical services, thus each individual could get the opportunity
                        to receive the qualitative medical assistance.</p>
                    <p class="aboutsec-content">
                        Medicare Plus Hospital is the community hospital that you can rely on,
                        which will offer you the world-class medical care and will be integrated with your Medicare Plus
                        benefits.
                        We foster excellence in clinical services and offer caring care to achieve optimal health
                        outcomes to you and your family. Quality care, covered.
                    </p>

                    <a href="about.php" class="read-more-button"> Read More</a>
                </div>
            </div>
        </div>
    </div>

<div class="doctors-section" id="doctors">
    <div class="doctors-header-container">
        <h1>Our Doctors and Medical Professionals</h1>
        <p class="specialists-subtitle">Our Specialists</p>

        <div class="doctor-nav-arrows">
            <span class="nav-arrow prev-arrow" id="prev-slide">❮</span>
            <span class="nav-arrow next-arrow" id="next-slide">❯</span>
        </div>
    </div>

    <div class="doctor-list-container">
        <div class="scrollable-doctor-list">
            
            <?php
            include_once 'db_connect.php'; 

            $slider_sql = "SELECT * FROM doctors";
            $slider_result = $conn->query($slider_sql);

            if ($slider_result && $slider_result->num_rows > 0) {
                while($doc = $slider_result->fetch_assoc()) {
            ?>
                <div class="doc-card">
                    <div class="doc-image-wrapper">
                        <img src="<?php echo htmlspecialchars($doc['image_path']); ?>" alt="<?php echo htmlspecialchars($doc['full_name']); ?>">
                    </div>
                    <div class="doc-info-panel">
                        <div class="doc-specialty"><?php echo htmlspecialchars($doc['specialty']); ?></div>
                        <h2 class="doc-name"><?php echo htmlspecialchars($doc['full_name']); ?></h2>
                        <p class="doc-quote">"<?php echo htmlspecialchars($doc['quote']); ?>"</p>
                        
                        <a href="doctor_profile.php?id=<?php echo $doc['id']; ?>" class="profile-link">
                            <span class="arrow-icon">❯</span>
                        </a>
                    </div>
                </div>
            <?php
                } 
            } else {
                echo "<p>No doctors available at the moment.</p>";
            }
            ?>
                 
        
            </div>
            <a href="Doctor_login.php" class="read-more-button"> Doctor Login</a>
    </div>
</div>

    
    <div class="our-service" id="services">
        <div class="service-heading">
            <h2>Our Services</h2>
        </div>

        <div class="main-services">
            <div class="inner-services">
                <div class="service-icon">
                    <i class="fa-regular fa-heart"></i>
                </div>
                <h3>Cardiology</h3>
                <p>Diagnosis and treatment of heart conditions like heart disease, heart failure, arrhythmias, and
                    hypertension. Services include Echocardiograms (ultrasound of the heart), EKGs/ECGs (measures
                    electrical activity), Stress Tests, Cardiac Catheterization, and managing preventative heart health.
                </p>
            </div>

            <div class="inner-services">
                <div class="service-icon">
                    <i class="fa-solid fa-child-reaching"></i>
                </div>
                <h3>Pediatrics</h3>
                <p>Provides Primary Care for children, including well-child checkups, vaccinations, screening for
                    developmental and behavioral issues, and managing common childhood illnesses, injuries, and chronic
                    conditions.</p>
            </div>

            <div class="inner-services">
                <div class="service-icon">
                    <i class="fa-solid fa-stethoscope"></i>
                </div>
                <h3>Internal Medicine</h3>
                <p>Provides comprehensive Primary Care for adults, focusing on the diagnosis and long-term management of
                    complex illnesses and chronic conditions like diabetes, arthritis, and common infections. Internists
                    often refer patients to subspecialists.</p>
            </div>

            <div class="inner-services">
                <div class="service-icon">
                    <i class="fa-solid fa-bed-pulse"></i>
                </div>
                <h3>General Surgery</h3>
                <p>Performs operations to treat diseases and injuries, often focusing on the abdomen and related organs
                    (e.g., appendectomy, hernia repair, gall bladder removal). Many surgeons have subspecialties like
                    trauma, breast, or colon and rectal surgery.</p>
            </div>

            <div class="inner-services">
                <div class="service-icon">
                    <i class="fa-solid fa-square-h"></i>
                </div>
                <h3>Orthopedics</h3>
                <p>Diagnosis and treatment (both surgical and non-surgical) of injuries and diseases of the
                    musculoskeletal system, such as fractures, arthritis, joint replacements, and sports injuries.</p>
            </div>

            <div class="inner-services">
                <div class="service-icon">
                    <i class="fa-solid fa-hand-dots"></i>
                </div>
                <h3>Dermatology</h3>
                <p>Diagnosis and treatment of conditions affecting the skin, scalp, hair, and nails (e.g., acne, eczema,
                    psoriasis, skin cancer). Services include skin biopsies, mole removal, and cosmetic procedures.</p>
            </div>

        </div>
        <a href="services.php" class="read-more-button"> More Details </a>
    </div>

     <div class="Patient Reviews" id="Reviews">
        <div class="review-container">
            <h1>Patient Reviews</h1>
            <p>See what our patients are saying about our doctors.</p>

            <div class="review-grid">
                <?php
                if (!isset($conn)) {
                    include 'db_connect.php';
                }

                $review_sql = "
                    SELECT 
                        dr.doctor_name, 
                        dr.rating, 
                        dr.review_comment, 
                        p.full_name AS patient_name
                    FROM doctor_ratings dr
                    JOIN patients p ON dr.patient_id = p.id
                    ORDER BY dr.created_at DESC
                    LIMIT 6"; 
                
                $review_result = $conn->query($review_sql);

                if ($review_result && $review_result->num_rows > 0) {
                    while ($row = $review_result->fetch_assoc()) {
                        $name_parts = explode(' ', $row['patient_name']);
                        $first_name = $name_parts[0];
                        $last_initial = isset($name_parts[1]) ? strtoupper(substr($name_parts[1], 0, 1)) . '.' : '';
                        $display_name = htmlspecialchars($first_name . ' ' . $last_initial);

                        echo '<div class="review-card">';
                        echo '  <h3>' . htmlspecialchars($row['doctor_name']) . '</h3>';

                        echo '  <div class="star-rating-display">';
                        for ($i = 0; $i < 5; $i++) {
                            if ($i < $row['rating']) {
                                echo '<span class="star-filled">★</span>';
                            } else {
                                echo '<span class="star-empty">★</span>';
                            }
                        }
                        echo '  </div>';

                        if (!empty($row['review_comment'])) {
                            echo '  <p class="review-comment-text">"' . htmlspecialchars($row['review_comment']) . '"</p>';
                        }

                        echo '  <p class="reviewer-name">Reviewed by: <strong>' . $display_name . '</strong></p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p style="text-align:center; width:100%;">No reviews have been submitted yet.</p>';
                }
                ?>
            </div>
            
        
        </div>
    </div>

    <section class="location-section" id="location">
        <h2>Location</h2>
        <p>We’re here to serve you with care and expertise. Visit us or get directions below.</p>

        <div class="map-container">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126743.75433888894!2d79.7861641!3d6.9270786!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2595a5aa3e5d3%3A0x6b6b1d4ddddd5a5a!2sColombo%2C%20Sri%20Lanka!5e0!3m2!1sen!2slk!4v1698851180992!5m2!1sen!2slk"
                width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </section>

    <footer id="contact" role="contentinfo">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-left">
                    <h2 class="footer-logo">MediCare Plus</h2>
                    <div class="footer-contact">
                        <h3>Contact:</h3>
                      <p>
    Mob: <a href="tel:+94771234567" class="footer-link">+94 77 123 4567</a><br>
    Email: <a href="mailto:hello@medicareplus.lk" class="footer-link">hello@medicareplus.lk</a>
</p>
                    </div>
                </div>

                <div class="footer-right">
                    <div class="footer-section">
                        <h3>About Us</h3>
                        <p>Our Mission • Leadership • Quality Care • Careers</p>
                    </div>

                    <div class="footer-section">
                        <h3>Patient Resources</h3>
                        <p>Billing • Insurance • Visitor Guide • Patient Portal</p>
                    </div>
                </div>
            </div>

            <hr>

            <div class="footer-bottom">
                © <span id="year"></span> MediCare Plus. All rights reserved. 123 Health Street, Colombo, Sri Lanka.
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>