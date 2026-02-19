<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management Website</title> 

    <script src="https://kit.fontawesome.com/c1df782baf.js"></script>

    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    
    <link rel="stylesheet" href="/medicare/style.css">

    <script src="/medicare/script.js" defer></script>

</head>

<body>

    <header class="top-header">
        <div class="top-bar">
            <div class="top-left">
              <span>24/7 Hotline: <a href="tel:+94771234567" class="phone-link">+94 77 123 4567</a></span>
            </div>
            <div class="top-right">
                <a href="/medicare/online_payments.php" class="top-link">Online Payments</a>
               
               
            </div>
        </div>

        <div class="main-header">
            <div class="logo">
                <img src="/medicare/images/medicareLogo.png" alt="Medicare Plus Logo">
            </div>

            <button class="mobile-nav-toggle" aria-controls="main-nav" aria-expanded="false">
                <span class="sr-only">Menu</span>
                <i class="fas fa-bars" aria-hidden="true"></i>
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>

            <nav class="main-nav" id="main-nav">
                <ul>
                    <li><a href="/medicare/#home">Home</a></li>
                    <li><a href="/medicare/#about">About</a></li>
                    <li><a href="/medicare/#services">Care & Services</a></li>
                    <li><a href="/medicare/#doctors">Doctors</a></li>
                    <li><a href="/medicare/#contact">Contact</a></li>
                    <li><a href="/medicare/#location">Location</a></li>
                    <li><a href="/medicare/#Reviews">Patient Reviews</a></li>
                    <li class="mobile-nav-btn">
                        <a class="appointment-btn" href="/medicare/appointment.php">Doctor Appointments</a>
                    </li>
                </ul>
            </nav>

            <div class="search-area">
                <a class="appointment-btn" href="/medicare/appointment.php">Doctor Appointments</a>
            </div>
        </div>
    </header>

