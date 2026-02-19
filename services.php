<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Hospital Care & Services</title>
     <link rel="icon" href="images/logo.png" type="image/png">
     <link rel="stylesheet" href="style.css" />
    <style>
        /* --- Basic Page Setup --- */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6; 
            color: #333;
        }

        /* --- Main Container --- */
        .services-container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        /* --- Service Block (The main component) --- */
        .service-block {
            display: flex;
            background-color: #ffffff; 
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden; 
            align-items: stretch; 
        }

        /* --- Image and Text Columns --- */
        .service-image,
        .service-text {
            flex: 1 1 50%; 
        }

        /* --- Image Styling --- */
        .service-image img {
            width: 100%;
            height: 100%;
            object-fit: cover; 
            display: block;
        }

        /* --- Text Content Styling --- */
        .service-text {
            padding: 40px;
            box-sizing: border-box; 
        }

        .service-text h2 {
            font-size: 2rem; 
            margin-top: 0;
            color: #102a43;
        }

        .service-text p {
            font-size: 1.1rem; 
            line-height: 1.6;
            color: #486581;
        }

     
        .service-block:nth-child(even) {
            flex-direction: row-reverse;
        }
        
      
        @media (max-width: 768px) {
            .service-block,
            .service-block:nth-child(even) {
                /* Stack vertically */
                flex-direction: column;
            }

            .service-text {
                padding: 30px;
            }

            .service-text h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="services-container">

        <section class="service-block">
            <div class="service-image">
                <img src="images/R.jpg" alt="Cardiology department services">
            </div>
            <div class="service-text">
                <h2>Cardiology</h2>
                <p>Our Cardiology department specializes in the diagnosis, treatment, and prevention of diseases affecting the heart and blood vessels. We manage conditions such as <strong>coronary artery disease, heart failure, angina, arrhythmias (irregular heartbeats), and hypertension</strong>.</p>
                <p>Advanced diagnostic services include Echocardiograms, EKGs, Stress Tests, and Cardiac Catheterization. We also perform interventional procedures like <strong>angioplasty, stent placement, and pacemaker implantation</strong> to restore heart function.</p>
            </div>
        </section>

        <section class="service-block">
            <div class="service-image">
                <img src="images/pediatrics.jpg" alt="Pediatrics department services for children">
            </div>
            <div class="service-text">
                <h2>Pediatrics</h2>
                <p>We provide comprehensive medical care for <strong>infants, children, and adolescents</strong>. Our services range from preventative <strong>well-child checkups, growth monitoring, and vaccinations</strong> to the diagnosis and treatment of common childhood illnesses, injuries, and chronic conditions.</p>
                <p>Our team manages everything from acute infections, asthma, and allergies to providing developmental screenings and nutritional guidance to ensure your child stays healthy from birth through their teenage years.</p>
            </div>
        </section>

        <section class="service-block">
            <div class="service-image">
                <img src="images/Internal Medicine.jpg" alt="Internal Medicine department services for adults">
            </div>
            <div class="service-text">
                <h2>Internal Medicine</h2>
                <p>Our Internists, or "doctors for adults," provide comprehensive primary care, focusing on <strong>disease prevention, health promotion, and managing complex, long-term conditions</strong>. We diagnose and treat a wide spectrum of illnesses, including diabetes, arthritis, hypertension, thyroid disorders, and respiratory illnesses like COPD.</p>
                <p>We excel at managing patients with <strong>multiple chronic conditions</strong>, coordinating care, and referring to subspecialists when needed to ensure a holistic approach to your health.</p>
            </div>
        </section>

        <section class="service-block">
            <div class="service-image">
                <img src="images/General Surgery.jpg" alt="General Surgery department services">
            </div>
            <div class="service-text">
                <h2>General Surgery</h2>
                <p>The General Surgery department provides expert surgical care for a wide range of conditions, with a primary focus on the abdomen. Common procedures include <strong>appendectomy, hernia repair, and gall bladder removal</strong>, often using <strong>minimally invasive (laparoscopic) techniques</strong> for faster recovery.</p>
                <p>Our surgeons also treat conditions related to the thyroid, skin, and soft tissues, and have subspecialties in trauma, breast surgery, and colon and rectal surgery.</p>
            </div>
        </section>

        <section class="service-block">
            <div class="service-image">
                <img src="images/Orthopedics.jpg" alt="Orthopedics department services for bones and joints">
            </div>
            <div class="service-text">
                <h2>Orthopedics</h2>
                <p>Our Orthopedics team diagnoses and treats injuries and diseases of the musculoskeletal system, which includes bones, joints, ligaments, tendons, and muscles. We treat conditions such as <strong>fractures, arthritis, spine disorders, and sports injuries</strong>.</p>
                <p>We offer a full spectrum of care, from non-surgical options like <strong>physical therapy and injections</strong> to advanced surgical procedures like <strong>total knee and hip replacements</strong> and <strong>arthroscopic surgery</strong> for shoulders and knees.</p>
            </div>
        </section>

        <section class="service-block">
            <div class="service-image">
                <img src="images/Dermatology.jpg" alt="Dermatology department services for skin">
            </div>
            <div class="service-text">
                <h2>Dermatology</h2>
                <p>Our dermatologists specialize in conditions affecting the <strong>skin, hair, and nails</strong>. We diagnose and treat common issues like <strong>acne, eczema, psoriasis, rosacea, and warts</strong>, as well as perform regular skin cancer screenings and mole removals.</p>
                <p>We also offer specialized procedures like <strong>Mohs surgery</strong> for skin cancer treatment, skin biopsies, and a range of cosmetic services including <strong>laser treatments, chemical peels, and injectables</strong> (like Botox and fillers).</p>
            </div>
        </section>

    </div>
    
     <?php include 'footer.php'; ?>
</body>
</html>