<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | ZI-ENGINEER Maintenance & Solutions</title>
    <!-- Font Awesome for Social Media Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* --- THEME COLORS (Orange & Black Focus) --- */
        :root {
            --primary-color: #000000;      /* Black for Text/Headers */
            --secondary-color: #FF8C00;    /* Bright Orange for CTAs/Buttons */
            --white: #ffffff;             /* White Backgrounds */
            --light-grey: #f4f4f4;        /* Light Grey for Section separation */
            --border-color: #cccccc;
            --dark-grey: #333333;
        }

        /* --- Global Styles --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif; /* Using Inter font */
            color: var(--primary-color);
        }
        body {
            background-color: var(--white); /* Home page has a white base */
            line-height: 1.6;
            padding-top: 80px; /* Adjust this value based on header height */
        }
        
        a { text-decoration: none; }
        
        /* --- Button & CTA Mixin (Hover Added) --- */
        .cta-button {
            display: inline-block;
            background-color: var(--secondary-color);
            color: var(--white) !important;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.2s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            cursor: pointer;
        }
        .cta-button:hover {
            background-color: #e67e00;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        

        /* --- 1. HERO SECTION (Dynamic Background) --- */
        .hero-section {
            /* Fallback background while image loads (fallback/loading) */
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), var(--primary-color); 
            color: var(--white);
            padding: 100px 0;
            text-align: center;
            min-height: 400px; 
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            background-size: cover;
            background-position: center center;
            transition: background 0.5s ease-in-out;
        }
        /* Loading indicator style */
        .hero-section.loading::before {
            content: "Image Loading...";
            color: var(--secondary-color);
            font-size: 1.5em;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { opacity: 0.6; }
            50% { opacity: 1; }
            100% { opacity: 0.6; }
        }

        .hero-section h1 {
            color: var(--white);
            font-size: 3.5em;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        .hero-section p {
            color: var(--light-grey);
            font-size: 1.3em;
            margin-bottom: 40px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* --- QUICK BOOKING SECTION --- */
        .quick-booking-section {
            background-color: var(--light-grey);
            padding: 40px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .booking-card {
            background-color: var(--white);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            max-width: 900px;
            margin: auto;
        }

        .booking-card h2 {
            font-size: 2em;
            color: var(--secondary-color);
            margin-bottom: 10px;
            text-align: center;
        }

        .booking-card p {
            color: var(--dark-grey);
            margin-bottom: 25px;
            text-align: center;
            font-size: 1em;
        }

        .booking-form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            font-size: 0.9em;
            color: var(--primary-color);
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1em;
            color: var(--dark-grey);
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-group input:focus, .form-group select:focus { 
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(255, 140, 0, 0.3);
            outline: none;
        }

        .full-width {
            grid-column: 1 / -1;
        }
        
        /* --- CORPORATE PACKAGES STYLES --- */
        #corporate-packages {
            padding: 80px 0;
            background-color: var(--light-grey);
        }

        .package-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
            padding: 0 10px;
            margin-top: 50px;
        }

        @media (min-width: 768px) {
            .package-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .package-card {
            background-color: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 30px 25px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .package-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .package-card h3 {
            font-size: 1.8em;
            color: var(--secondary-color);
            margin-bottom: 15px;
            border-bottom: 2px solid var(--light-grey);
            padding-bottom: 10px;
        }

        .package-card .price {
            font-size: 2.2em;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 25px;
        }
        .package-card .price small { 
             font-size: 0.5em;
             font-weight: normal;
             color: var(--dark-grey);
        }

        .package-card ul {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
            text-align: left;
            flex-grow: 1; 
        }

        .package-card ul li {
            padding: 10px 0;
            border-bottom: 1px dashed var(--border-color);
            color: var(--dark-grey);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95em;
        }

        .package-card ul li::before {
            content: '✓';
            color: var(--secondary-color);
            font-weight: bold;
            font-size: 1.2em;
        }
        
        .package-card ul li:last-child {
            border-bottom: none;
        }
        
        /* Featured Card Style (Silver Plan) */
        .featured-card {
            background-color: var(--primary-color); 
            color: var(--white);
            transform: scale(1.05); 
            border: 3px solid var(--secondary-color); 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            z-index: 10;
        }

        .featured-card:hover {
            transform: scale(1.08) translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .featured-card h3, .featured-card .price {
            color: var(--secondary-color); 
        }
        
        .featured-card .price small { 
            color: var(--secondary-color) !important;
        }

        .featured-card ul li {
            border-bottom: 1px dashed var(--dark-grey);
            color: var(--white);
        }
        
        .featured-card ul li::before {
            color: var(--secondary-color);
        }

        .featured-cta {
            background-color: var(--secondary-color);
            color: var(--primary-color) !important;
            font-weight: bold;
            border: 2px solid var(--secondary-color);
        }

        .featured-cta:hover {
            background-color: #ff9933; 
            color: var(--primary-color) !important;
        }
        .package-card:not(.featured-card) .cta-button {
            background-color: var(--dark-grey);
            border: 2px solid var(--dark-grey);
            color: var(--white) !important;
        }
        .package-card:not(.featured-card) .cta-button:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: var(--white) !important;
        }
        
        /* --- 2. ABOUT US SECTION --- */
        .about-section {
            padding: 60px 0;
            background-color: var(--light-grey); 
            text-align: center;
        }
        .about-section h2 {
            font-size: 2.2em;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }
        .about-section p {
            color: var(--dark-grey);
            max-width: 800px;
            margin: 0 auto 30px auto;
            font-size: 1.1em;
        }
        .about-stats {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            margin-top: 30px;
            gap: 20px;
        }
        .stat-item {
            padding: 20px;
            border-left: 3px solid var(--secondary-color);
            text-align: left;
            transition: background-color 0.3s;
        }
        .stat-item:hover {
            background-color: rgba(255, 140, 0, 0.05);
        }

        .stat-item h3 {
            color: var(--primary-color);
            font-size: 2.5em;
            margin: 0;
            line-height: 1;
        }
        .stat-item p {
            color: var(--dark-grey);
            font-size: 0.9em;
            margin: 0;
        }

        /* --- 3. KEY SERVICES SECTION --- */
        .services-section {
            padding: 60px 0;
            background-color: var(--white); 
            text-align: center;
        }
        .services-section h2 {
            font-size: 2.5em;
            color: var(--primary-color);
            margin-bottom: 50px;
        }
        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        .service-card {
            background: var(--light-grey); 
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s, border 0.3s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 250px;
            border: 1px solid transparent;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(255, 140, 0, 0.2);
            border: 1px solid var(--secondary-color);
        }
        .icon {
            font-size: 3.5em;
            color: var(--secondary-color);
            margin-bottom: 15px;
            display: block;
        }
        .service-card h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: var(--primary-color);
        }
        .service-card p {
            color: var(--dark-grey);
            margin-bottom: 20px;
        }
        .service-card .cta-mini {
            color: var(--secondary-color) !important;
            font-weight: bold;
            margin-top: auto;
            text-transform: uppercase;
            transition: color 0.3s;
        }
        .service-card:hover .cta-mini { 
            color: var(--primary-color) !important; 
        }

        /* --- 4. CONTACT CTA BANNER --- */
        .contact-cta-banner {
            background-color: var(--primary-color);
            padding: 60px 0;
            text-align: center;
        }
        .contact-cta-banner h2 {
            color: var(--white);
            font-size: 2.5em;
            margin-bottom: 15px;
        }
        .contact-cta-banner p {
            color: var(--light-grey);
            margin-bottom: 30px;
            font-size: 1.1em;
        }

        /* --- 5. Footer Styles (Updated for Font Awesome Icons) --- */
        footer { 
            background-color: var(--primary-color); 
            color: var(--white); 
            padding: 30px 0; 
            font-size: 0.9em;
            border-top: 5px solid var(--secondary-color);
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); 
            gap: 20px;
            text-align: left;
        }
        footer h4 {
            color: var(--secondary-color); 
            margin-bottom: 15px;
            font-size: 1.1em;
        }
        footer a, footer p, footer div {
            color: var(--light-grey) !important;
            display: block;
            margin-bottom: 5px;
        }
        
        footer a {
            transition: color 0.3s, padding-left 0.2s;
        }
        footer a:hover {
            color: var(--secondary-color) !important;
            padding-left: 5px;
        }
        
        /* SOCIAL MEDIA ICON STYLING */
        footer .social-icons-container {
            margin-top: 15px;
            display: flex; 
            align-items: center;
        }
        footer .social-icons-container span {
            color: var(--white) !important; 
            font-weight: bold; 
            margin-right: 15px;
            font-size: 1em;
        }
        /* Custom social media icon styling */
        footer .social-icons-container a {
            display: inline-flex; justify-content: center; align-items: center;
            width: 38px; height: 38px;
            border: 2px solid var(--white);
            border-radius: 50%;
            margin-right: 12px;
            font-size: 1.2em;
            color: var(--white) !important; 
            transition: background-color 0.3s, border-color 0.3s;
        }
        footer .social-icons-container a:hover {
            background-color: var(--secondary-color); 
            border-color: var(--secondary-color);
        }
        /* Font Awesome icon color fix */
        footer .social-icons-container a i {
            color: var(--white) !important;
        }
        footer .social-icons-container a:hover i {
            color: var(--primary-color) !important; /* Change icon color on hover to match background */
        }
        
        /* Mobile Adjustments for Footer */
        @media (max-width: 600px) {
            .footer-grid { grid-template-columns: 1fr; text-align: center; }
            footer h4 { margin-top: 20px; }
            footer p, footer a, footer div { margin-bottom: 10px; }
            footer .social-icons-container { justify-content: center; margin-top: 20px; }
            .featured-card { transform: scale(1.02); } 
            .featured-card:hover { transform: scale(1.05) translateY(-3px); }
        }

        /* --- Modal/Popup Styles for Form Success (NEW CSS) --- */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7); /* Dark semi-transparent background */
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2000; /* High z-index to cover everything */
            visibility: hidden; /* Hidden by default */
            opacity: 0;
            transition: visibility 0.3s, opacity 0.3s;
        }

        .modal-overlay.visible {
            visibility: visible;
            opacity: 1;
        }

        .modal-content {
            background-color: var(--white);
            padding: 40px;
            border-radius: 12px;
            width: 90%;
            max-width: 450px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transform: scale(0.9);
            transition: transform 0.3s ease-out;
        }
        
        .modal-overlay.visible .modal-content {
            transform: scale(1);
        }

        .modal-content i {
            font-size: 3.5em;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        
        /* Custom style for error/warning icons */
        .modal-content .fas.fa-exclamation-triangle, 
        .modal-content .fas.fa-unlink {
            color: #ff4500; /* Darker orange/red for warning/error */
        }

        .modal-content h3 {
            font-size: 2em;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .modal-content p {
            color: var(--dark-grey);
            font-size: 1.1em;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .modal-close-button {
            background-color: var(--secondary-color);
            color: var(--white) !important;
            padding: 10px 25px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .modal-close-button:hover {
            background-color: #e67e00;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    
    <?php
include 'includes/header.php';
?>
    <main>
        <!-- 1. HERO SECTION (DYNAMIC IMAGE BACKGROUND) -->
        <section class="hero-section loading" id="hero-section">
            <div class="container">
                <h1>Reliable 360-Degree Maintenance & Repair in Karachi</h1>
                <p>From AC cooling to complex wiring and plumbing, ZI-ENGINEER is your one-stop solution for high-quality facility management and quick repairs.</p>
                <!-- CTA links directly to the form below -->
                <a href="#quick-book" class="cta-button">Request Site Inspection Now</a>
            </div>
        </section>

        <!-- QUICK BOOKING SECTION (Form is still present on the front page) -->
        <section class="quick-booking-section" id="quick-book">
            <div class="container">
                <div class="booking-card">
                    <h2>Book A Call Back (Single Service)</h2>
                    <p>Apni service details darj karien. Hamari team jald hi aapse raabta karegi.</p>

                    <form action="https://formsubmit.co/zafar64485@gmail.com" method="POST" id="booking-form">
                        
                        <div class="booking-form-grid">
                            
                            <div class="form-group">
                                <label for="name">Full Name (Pura Naam)</label>
                                <input type="text" id="name" name="name" placeholder="Aapka pura naam" required>
                            </div>

                            <div class="form-group">
                                <label for="number">Contact Number (Rabta Number)</label>
                                <input type="tel" id="number" name="number" placeholder="+92-3xxxxxxxxx" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="service">Required Service (Service)</label>
                                <select id="service" name="service" required>
                                    <option value="" disabled selected>Select a Service</option>
                                    <option value="AC & HVAC Maintenance">AC & HVAC Maintenance</option>
                                    <option value="Electrician Services">Electrician Services</option>
                                    <option value="Plumbing Solutions">Plumbing Solutions</option>
                                    <option value="IT, Screen & Gadget Repair">IT, Screen & Gadget Repair</option>
                                    <option value="Carpentry & Woodwork">Carpentry & Woodwork</option>
                                    <option value="Civil Works & Tiling">Civil Works & Tiling</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="city">City (Shehar)</label>
                                <input type="text" id="city" name="city" placeholder="e.g., Karachi" required>
                            </div>

                            <div class="form-group full-width">
                                <label for="address">Area / Detailed Address (Ilaqa / Pata)</label>
                                <input type="text" id="address" name="address" placeholder="Ilaqa, street name, house/flat number" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="cta-button" style="width: 100%; margin-top: 25px;">Request A Call Back</button>
                    </form>
                </div>
            </div>
        </section>

        <!-- CORPORATE ANNUAL MAINTENANCE PACKAGES -->
        <section id="corporate-packages">
            <div class="container">
                <h2 style="text-align: center; margin-bottom: 20px; font-size: 2.5em; color: var(--primary-color);">Corporate Annual Maintenance Packages</h2>
                <p style="text-align: center; margin-bottom: 50px; color: var(--dark-grey); max-width: 800px; margin-left: auto; margin-right: auto;">Apne business operations ko smooth rakhein. Hamare corporate **AMC plans** aapke sabhi electrical aur mechanical needs ke liye complete coverage dete hain.</p>
                
                <div class="package-grid">
                    <!-- Package 1: Bronze -->
                    <div class="package-card">
                        <h3>Bronze Plan</h3>
                        <p class="price">Rs. 25,000<small>/Year</small></p>
                        <ul>
                            <li>4 Scheduled Checkups</li>
                            <li>2 Emergency Callouts</li>
                            <li>Basic Electrical Maintenance</li>
                            <li>Priority Response Time (8 Hrs)</li>
                        </ul>
                        <a href="#quick-book" class="cta-button">Select Bronze</a>
                    </div>

                    <!-- Package 2: Silver (Featured) -->
                    <div class="package-card featured-card">
                        <div class="featured-badge">MOST POPULAR</div>
                        <h3>Silver Plan</h3>
                        <p class="price">Rs. 45,000<small>/Year</small></p>
                        <ul>
                            <li>6 Scheduled Checkups</li>
                            <li>4 Emergency Callouts</li>
                            <li>Electrical & AC Maintenance</li>
                            <li>Priority Response Time (4 Hrs)</li>
                            <li>15% Discount on Spare Parts</li>
                        </ul>
                        <a href="#quick-book" class="cta-button featured-cta">Select Silver</a>
                    </div>

                    <!-- Package 3: Gold -->
                    <div class="package-card">
                        <h3>Gold Plan</h3>
                        <p class="price">Rs. 75,000<small>/Year</small></p>
                        <ul>
                            <li>12 Scheduled Checkups (Monthly)</li>
                            <li>Unlimited Emergency Callouts</li>
                            <li>Complete Building Maintenance</li>
                            <li>Immediate Response Time (2 Hrs)</li>
                            <li>25% Discount on Spare Parts</li>
                        </ul>
                        <a href="#quick-book" class="cta-button">Select Gold</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. ABOUT US SECTION -->
        <section class="about-section">
            <div class="container">
                <h2>Why Choose ZI-ENGINEER?</h2>
                <p>ZI-ENGINEER offers trusted technical consultancy and maintenance services for both residential and corporate clients. We ensure every job—big or small—is completed safely, professionally, and on time. Our goal is to provide lasting solutions, not just quick fixes.</p>

                <div class="about-stats">
                    <div class="stat-item">
                        <h3>10+</h3>
                        <p>Years of Expertise</p>
                    </div>
                    <div class="stat-item">
                        <h3>150+</h3>
                        <p>Projects Completed</p>
                    </div>
                    <div class="stat-item">
                        <h3>360°</h3>
                        <p>Comprehensive Solutions</p>
                    </div>
                    <div class="stat-item">
                        <h3>99%</h3>
                        <p>Customer Satisfaction</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. KEY SERVICES SECTION -->
        <section class="services-section">
            <div class="container">
                <h2>Our Core Services</h2>
                
                <div class="service-grid">
                    
                    <!-- SERVICE CARD 1: AC & HVAC -->
                    <a href="services.php" class="service-card">
                        <div>
                            <span class="icon">❄️</span> 
                            <h3>AC & HVAC Maintenance</h3>
                            <p>Full installation, deep cleaning, gas charging, and repair services for all residential and commercial AC units.</p>
                        </div>
                        <span class="cta-mini">Learn More &rarr;</span>
                    </a>

                    <!-- SERVICE CARD 2: Electrician -->
                    <a href="services.php" class="service-card">
                        <div>
                            <span class="icon">⚡</span> 
                            <h3>Electrician Services</h3>
                            <p>Wiring repair, short-circuit fixing, panel board installation, and emergency power restoration.</p>
                        </div>
                        <span class="cta-mini">Learn More &rarr;</span>
                    </a>

                    <!-- SERVICE CARD 3: Plumbing -->
                    <a href="services.php" class="service-card">
                        <div>
                            <span class="icon">💧</span>
                            <h3>Plumbing Solutions</h3>
                            <p>Leak detection, tap and fixture repair, water tank installation, and complete drainage unclogging.</p>
                        </div>
                        <span class="cta-mini">Learn More &rarr;</span>
                    </a>

                    <!-- NEW SERVICE 4: IT, SCREEN & GADGET REPAIR -->
                    <a href="services.php" class="service-card">
                        <div>
                            <span class="icon">💻</span> 
                            <h3>IT, Screen & Gadget Repair</h3>
                            <p>Laptop/desktop repair, screen replacement, software troubleshooting, and CCTV camera setup/maintenance.</p>
                        </div>
                        <span class="cta-mini">Learn More &rarr;</span>
                    </a>

                    <!-- NEW SERVICE 5: CARPENTRY & WOODWORK -->
                    <a href="services.php" class="service-card">
                        <div>
                            <span class="icon">🔨</span> 
                            <h3>Carpentry & Woodwork</h3>
                            <p>Door/window repair, custom furniture assembly, cabinet installation, and general wood maintenance services.</p>
                        </div>
                        <span class="cta-mini">Learn More &rarr;</span>
                    </a>

                    <!-- NEW SERVICE 6: CIVIL WORKS & TILING -->
                    <a href="services.php" class="service-card">
                        <div>
                            <span class="icon">🧱</span> 
                            <h3>Civil Works & Tiling</h3>
                            <p>Small-scale wall repair, minor construction, plastering, and professional floor/wall tiling installation.</p>
                        </div>
                        <span class="cta-mini">Book Now &rarr;</span>
                    </a>
                </div>
                
                <div style="margin-top: 40px; text-align: center;">
                    <!-- Button links to the form section at the top -->
                    <a href="#quick-book" class="cta-button">Book Your Single Service Now</a>
                </div>
            </div>
        </section>
        
        <!-- 4. CONTACT CTA BANNER -->
        <section class="contact-cta-banner">
            <div class="container">
                <h2>Discuss Your Corporate Needs</h2>
                <p>Need a custom Annual Maintenance Contract (AMC)? Humse raabta karein for a free facility assessment and quote.</p>
                <a href="#corporate-packages" class="cta-button">View Packages &rarr;</a>
            </div>
        </section>

    </main>

    <?php
include 'includes/footer.php';
?>

    <!-- SUCCESS POPUP MODAL (UPDATED HTML STRUCTURE with IDs) -->
    <div class="modal-overlay" id="success-modal">
        <div class="modal-content">
            <!-- Added ID for dynamic icon -->
            <i class="fas fa-check-circle" id="modal-icon"></i> 
            <!-- Added ID for dynamic title -->
            <h3 id="modal-title">Request Successful! (درخواست کامیاب!)</h3> 
            <!-- Dynamic message will be inserted here -->
            <p id="modal-message">Aapki request mil gayi hai. Hum aapko jald hi call kareinge.</p>
            <button class="modal-close-button" id="modal-close-button">Close (بند کریں)</button>
        </div>
    </div>

    <script>
        // --- FORM SUBMISSION LOGIC (UPDATED FOR FORMSPREE) ---
        const successModal = document.getElementById('success-modal');
        const modalMessage = document.getElementById('modal-message');
        const modalCloseButton = document.getElementById('modal-close-button');
        const modalIcon = document.getElementById('modal-icon');
        const modalTitle = document.getElementById('modal-title');
        const bookingForm = document.getElementById('booking-form');

        // Formspree Endpoint
        const formspreeUrl = "https://formspree.io/f/xeorvrdn";
        
        function closeModal() {
            successModal.classList.remove('visible');
            // Reset modal to success state default when closing
            modalIcon.className = 'fas fa-check-circle';
            modalTitle.textContent = 'Request Successful! (درخواست کامیاب!)';
        }

        // Close modal when the button is clicked
        modalCloseButton.addEventListener('click', closeModal);
        
        // Close modal if user clicks on the dark overlay (outside the content)
        successModal.addEventListener('click', (e) => {
            if (e.target === successModal) {
                closeModal();
            }
        });

        bookingForm.addEventListener('submit', async function(event) {
            event.preventDefault(); 
            
            // --- Data Collection ---
            const name = document.getElementById('name').value;
            // Get the text of the selected service, not just the value
            const serviceSelect = document.getElementById('service');
            const service = serviceSelect.options[serviceSelect.selectedIndex].text;
            const number = document.getElementById('number').value;
            const city = document.getElementById('city').value;
            const address = document.getElementById('address').value;

            // Data payload for Formspree
            const formData = {
                'Full Name': name,
                'Contact Number': number,
                'Service Required': service,
                'City': city,
                'Area/Address': address
                // Formspree will handle the email sending to the configured address
            };

            // Show temporary loading/sending state (Optional)
            modalTitle.textContent = 'Sending Request... (درخواست بھیج رہے ہیں...)';
            modalIcon.className = 'fas fa-circle-notch fa-spin'; // Loading icon
            modalMessage.innerHTML = 'Aapki request Formspree ke zariye bhej rahe hain. Please wait...';
            successModal.classList.add('visible');

            try {
                const response = await fetch(formspreeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json' // Important for JSON submission
                    },
                    body: JSON.stringify(formData)
                });

                if (response.ok) {
                    // SUCCESS: Formspree successfully received the data
                    const successMessage = `Shukriya, **${name}**! Aapki **${service}** service ki request mil gayi hai aur email bhej di gayi hai. Hamari team aapko jald hi **${number}** par raabta karegi.`;
                    
                    // Update modal to show success state
                    modalTitle.textContent = 'Request Successful! (درخواست کامیاب!)';
                    modalIcon.className = 'fas fa-check-circle';
                    modalMessage.innerHTML = successMessage;
                    
                    // Clear the form
                    bookingForm.reset();

                } else {
                    // ERROR: Formspree rejected the submission (e.g., rate limit)
                    const errorJson = await response.json();
                    console.error('Formspree Submission Error:', errorJson);
                    const errorMessage = `Maazrat, request bhejte waqt koi masla hogaya hai (Code: ${response.status}). Barah-e-mehrbani, +92-314-222-3454 par call karein.`;
                    
                    // Update modal to show error state
                    modalTitle.textContent = 'Submission Error! (غلطی!)';
                    modalIcon.className = 'fas fa-exclamation-triangle';
                    modalMessage.innerHTML = errorMessage;
                }

            } catch (error) {
                // NETWORK ERROR (e.g., no internet, CORS failure)
                console.error('Network or CORS error submitting form:', error);
                const networkError = 'Internet connection ka masla hai ya server se rabta nahi ho pa raha. Please dobara koshish karein ya seedha +92-314-222-3454 par call karein.';

                // Update modal to show network error state
                modalTitle.textContent = 'Network Error! (نیٹ ورک کی خرابی!)';
                modalIcon.className = 'fas fa-unlink';
                modalMessage.innerHTML = networkError;
            }
            // Ensure the modal is visible (it was set to visible before fetch, but this handles the final display)
            successModal.classList.add('visible');
        });

        // --- NAVIGATION & HEADER ANIMATION LOGIC ---
        const header = document.getElementById('main-header');
        const toggleButton = document.getElementById('menu-toggle');
        const mainNav = document.getElementById('main-nav');
        
        // 1. Fixed Header/Scroll Animation
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // 2. Mobile Menu Toggle
        toggleButton.addEventListener('click', () => {
            mainNav.classList.toggle('active');
            // Change icon from bars to X when active
            const icon = toggleButton.querySelector('i');
            if (mainNav.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // --- IMAGE GENERATION LOGIC (Uses Imagen API for Hero Background) ---
        const imageGenerationPrompt = "A professional, cinematic wide-shot image of a clean, modern facility where different maintenance tasks are subtly integrated. Show a technician's hand holding a wrench, a blueprint overlay, and glowing lines connecting various services (AC, electrical panel, plumbing pipes) against a clean, dark background. Use black, white, and bright orange accents. High detail, photorealistic.";
        const heroSection = document.getElementById('hero-section');
        const apiKey = ""; // API key is provided at runtime
        const apiUrl = `https://generativelanguage.googleapis.com/v1beta/models/imagen-3.0-generate-002:predict?key=${apiKey}`;

        /**
         * Converts a base64 string to a data URL.
         * @param {string} base64Data 
         * @returns {string} The data URL.
         */
        function base64ToDataUrl(base64Data) {
            return `data:image/png;base64,${base64Data}`;
        }

        /**
         * Fetches and displays a new image for the hero section with exponential backoff.
         */
        async function generateImage(prompt, attempt = 0) {
            if (attempt > 3) {
                console.error('Image generation failed after multiple retries. Using fallback placeholder.');
                // Fallback to static placeholder image if all retries fail
                heroSection.classList.remove('loading');
                heroSection.style.background = `linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                                                url('https://placehold.co/1200x500/000/ff8c00?text=ZI-ENGINEER+Maintenance') no-repeat center center/cover`;
                return;
            }

            try {
                const payload = { 
                    instances: [{ prompt: prompt }], 
                    parameters: { "sampleCount": 1 } 
                };
                
                const response = await fetch(apiUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                if (!response.ok) {
                    // Implement exponential backoff for retry
                    const delay = Math.pow(2, attempt) * 1000;
                    await new Promise(resolve => setTimeout(resolve, delay));
                    return generateImage(prompt, attempt + 1);
                }

                const result = await response.json();
                
                const base64Data = result?.predictions?.[0]?.bytesBase64Encoded;

                if (base64Data) {
                    const imageUrl = base64ToDataUrl(base64Data);
                    
                    // Set the generated image as background
                    heroSection.style.backgroundImage = `linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('${imageUrl}')`;
                    heroSection.classList.remove('loading');
                } else {
                    throw new Error('No image data found in response.');
                }

            } catch (error) {
                console.error('Error in image API call. Retrying or falling back.', error);
                const delay = Math.pow(2, attempt) * 1000;
                await new Promise(resolve => setTimeout(resolve, delay));
                return generateImage(prompt, attempt + 1);
            }
        }

        // Run the image generation on page load
        window.onload = function() {
            generateImage(imageGenerationPrompt);
        };
    </script>
</body>
</html>
