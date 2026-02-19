<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Medicare Plus Hospital</title>
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="images/logo.png" type="image/png">
</head>

<body>

    <?php include 'header.php'; ?>

    <header class="about-hero">
        <div class="hero-content container">
            <h1>About Medicare Plus Hospital: Innovation in Healthcare</h1>

        </div>
    </header>

    <section class="core-principles-section">
        <div class="container">
            <h2 class="section-title">🌟 Defining Clinical Excellence and Integrated Care</h2>
            <div class="principles-content">
                <p>
                    In an evolving healthcare landscape, simply providing care isn't enough. Medicare Plus Hospital
                    operates on a philosophy of <strong>Integrated Health Management</strong>. This model connects
                    complex clinical pathways—from initial diagnosis to long-term wellness—under one roof. Our
                    commitment is built on two non-negotiable pillars: <strong>Evidence-Based Clinical Mastery</strong>
                    and <strong>Transparent Financial Integration</strong>. We are dedicated not just to treating
                    illness, but to setting new benchmarks for preventive and personalized medicine.
                </p>
            </div>
        </div>
    </section>

    <section class="values-section">
        <div class="container">
            <h2 class="section-title">Our Core Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">❤️</div>
                    <h4>Compassion</h4>
                    <p>We treat every patient and their family with dignity, kindness, and empathy, creating a
                        supportive healing environment.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🏆</div>
                    <h4>Excellence</h4>
                    <p>We are relentless in our pursuit of the highest standards of clinical quality, patient safety,
                        and service.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🤝</div>
                    <h4>Integrity</h4>
                    <p>We build trust by being transparent, honest, and accountable in all our interactions with
                        patients and staff.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">💡</div>
                    <h4>Innovation</h4>
                    <p>We embrace cutting-edge technology and evidence-based practices to define the future of medicine.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <section class="mission-vision-section">
        <div class="container layout-grid">
            <div class="text-content">
                <h3 class="subsection-title">Our Mission</h3>
                <p>To provide accessible, high-quality, and compassionate healthcare services to our community. We are
                    committed to fostering a healing environment, promoting wellness, and advancing medicine through
                    education and research.</p>
            </div>
            <div class="text-content">
                <h3 class="subsection-title">Our Vision</h3>
                <p>To be the regional leader in patient-centered healthcare, renowned for our clinical excellence,
                    innovative spirit, and commitment to the health and well-being of every patient we serve.</p>
            </div>
        </div>
    </section>

    <section class="partner-section image-left">
        <div class="container layout-grid">
            <div class="image-placeholder">
                <img src="images/aboutpa.jpeg" alt="Image of a doctor and patient discussing treatment">
            </div>
            <div class="text-content">
                <h3 class="subsection-title">🤝 A Partnership Built on Trust and Outcomes</h3>
                <p>
                    We view every patient relationship as a long-term partnership. Our holistic approach emphasizes
                    patient advocacy, clear communication, and personalized treatment plans designed to respect
                    individual goals and quality of life.
                </p>
                <ul class="key-points">
                    <li>
                        <strong>Fellowship-Trained Specialists:</strong> Our medical team comprises board-certified and
                        often fellowship-trained experts who exceed national benchmarks in their specialties, ensuring
                        you receive advanced, focused attention.
                    </li>
                    <li>
                        <strong>Digital & Diagnostic Prowess:</strong> We maintain a continuous investment in
                        state-of-the-art medical technology—including AI-assisted diagnostics and minimally invasive
                        surgical suites—to improve accuracy and accelerate recovery times.
                    </li>
                    <li>
                        <strong>Proactive Wellness Pathways:</strong> Beyond acute treatment, our interdisciplinary
                        teams drive preventative health and chronic disease management programs, empowering patients to
                        maintain vitality and minimize future hospitalizations.
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <section class="benefits-section">
        <div class="container">
            <h3 class="subsection-title centered-title">✅ Advanced Patient Access and Financial Advocacy</h3>
            <div class="benefits-grid">

                <div class="benefit-card">
                    <div class="benefit-icon">💳</div>
                    <h4>Optimized Billing Integration</h4>
                    <p>Our dedicated financial teams specialize in Medicare Plus regulations and compliance, offering
                        transparent billing and proactive support to minimize financial surprises.</p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">💎</div>
                    <h4>Maximizing Entitlement Value</h4>
                    <p>We actively manage your healthcare journey to ensure you access every covered service and receive
                        the full, intended value of your Medicare Plus plan without administrative hurdles.</p>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon">⏱️</div>
                    <h4>Expedited Service Access</h4>
                    <p>Through our integrated appointment and referral system, we guarantee priority scheduling for
                        specialists and diagnostics, ensuring timely, critical care delivery.</p>
                </div>
            </div>

            <p class="final-cta">
                <strong>Our Promise to You:</strong> Cutting-edge medical capability combined with personalized,
                seamless patient care.
            </p>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <style>
        :root {

            --color-primary: #004080;

            --color-accent: #58b68b;

            --color-light-bg: #f8f9fa;

            --color-text: #333333;

        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Roboto', sans-serif;

            line-height: 1.6;
            color: var(--color-text);
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }

        .container {

            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        h1,
        h2,
        h3,
        h4 {
            color: var(--color-primary);
            font-weight: 700;
        }

        .section-title {
            text-align: center;
            font-size: 2.2rem;
            margin-bottom: 40px;
            padding-top: 40px;
        }

        .subsection-title {
            font-size: 1.8rem;
            border-bottom: 2px solid var(--color-accent);
            padding-bottom: 5px;
            margin-bottom: 20px;
        }

        .centered-title {
            text-align: center;
            border-bottom: none;
            margin-bottom: 50px;
        }



        .about-hero {

            background-image: linear-gradient(rgba(0, 40, 80, 0.6), rgba(0, 40, 80, 0.6)), url('https://via.placeholder.com/1600x600?text=Our+Modern+Hospital');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 100px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .about-hero h1 {
            color: white;
            font-size: 3rem;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .mission-statement {
            font-size: 1.25rem;
            font-weight: 300;
            max-width: 700px;
            margin: 0 auto;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }



        .core-principles-section,
        .partner-section,
        .mission-vision-section {
            padding: 60px 0;
        }

        .core-principles-section {
            background-color: var(--color-light-bg);
            text-align: center;
        }

        .principles-content p {
            font-size: 1.15rem;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.7;
        }

        .principles-content p strong {
            color: var(--color-primary);
        }


        .values-section {
            padding: 60px 0;
            background-color: #ffffff;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .value-card {
            text-align: center;
            padding: 20px;
            border-radius: 8px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .value-icon {
            font-size: 3rem;
            line-height: 1;
            margin-bottom: 15px;
            color: var(--color-accent);
        }

        .value-card h4 {
            color: var(--color-primary);
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .value-card p {
            font-size: 0.95rem;
            line-height: 1.5;
            color: #555;
        }



        .mission-vision-section {
            background-color: var(--color-light-bg);
        }

        .mission-vision-section .layout-grid {
            gap: 50px;
        }

        .mission-vision-section .text-content {
            flex: 1;
        }

        .mission-vision-section .subsection-title {
            font-size: 1.6rem;
        }



        .partner-section {
            background-color: #ffffff;
        }

        .layout-grid {
            display: flex;
            gap: 40px;
            align-items: center;
        }

        .layout-grid .image-placeholder {
            flex: 1;
            min-width: 300px;
            height: 400px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .layout-grid .image-placeholder img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }


        .layout-grid .text-content {
            flex: 1.5;
        }

        .key-points {
            list-style: none;
            padding: 0;
            margin-top: 25px;
        }

        .key-points li {
            padding-left: 30px;
            position: relative;
            margin-bottom: 15px;
            font-size: 1.05rem;
        }

        .key-points li::before {
            content: "✓";
            color: var(--color-accent);
            font-weight: 800;
            font-size: 1.2rem;
            position: absolute;
            left: 0;
            top: 0;
            line-height: 1.6;
        }

        .key-points li strong {
            color: var(--color-primary);
        }


        .benefits-section {
            background-color: var(--color-light-bg);
            padding: 60px 0 80px 0;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .benefit-card {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid var(--color-accent);
        }

        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }


        .benefit-icon {
            font-size: 3.5rem;
            line-height: 1;
            margin-bottom: 20px;
        }

        .benefit-card h4 {
            color: var(--color-primary);
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 1.3rem;
        }


        .final-cta {
            text-align: center;
            margin-top: 60px;
            font-size: 1.25rem;
            font-weight: 400;
            color: var(--color-primary);
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            border-top: 4px solid var(--color-accent);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .final-cta strong {
            display: block;
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 10px;
        }



        @media (max-width: 768px) {
            .layout-grid {
                flex-direction: column;
            }

            .mission-vision-section .layout-grid {
                flex-direction: column;
                gap: 20px;
            }

            .layout-grid .image-placeholder {
                width: 100%;
                min-width: unset;
                height: 250px;
            }

            .about-hero h1 {
                font-size: 2.2rem;
            }

            .values-grid {

                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .values-grid {

                grid-template-columns: 1fr;
            }
        }
    </style>
</body>

</html>