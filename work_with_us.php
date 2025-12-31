<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work With Us | ZI-ENGINEER Maintenance & Solutions</title>
    <style>
        /* --- THEME COLORS (Orange & Black Focus) --- */
        :root {
            --primary-color: #000000;      /* Black for Text/Headers */
            --secondary-color: #FF8C00;    /* Bright Orange for CTAs/Buttons */
            --white: #ffffff;             /* White Backgrounds */
            --light-grey: #f4f4f4;        /* Light Grey for Section separation */
            --border-color: #cccccc;
            --dark-grey: #333333;
            --accent-blue: #007bff;        /* For subtle links/accents */
            --shadow-light: 0 10px 30px rgba(0, 0, 0, 0.08);
            --shadow-heavy: 0 15px 40px rgba(255, 140, 0, 0.2);
        }

        /* --- Global Styles --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: var(--primary-color);
        }
        body {
            background-color: var(--white);
            line-height: 1.6;
        }
        a { text-decoration: none; }
        
        /* --- Button & CTA Mixin --- */
        .cta-button {
            display: inline-block;
            background-color: var(--secondary-color);
            color: var(--white) !important;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 1em;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(255, 140, 0, 0.3);
        }
        .cta-button:hover {
            background-color: #e67e00;
            transform: translateY(-2px);
            box-shadow: var(--shadow-heavy);
        }
        .cta-secondary {
            background-color: var(--dark-grey);
            color: var(--white) !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
        .cta-secondary:hover { 
            background-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
        }

       
        
        /* --- WORK WITH US PAGE SPECIFIC STYLES (New Design) --- */
        .page-hero {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 100px 0 150px 0; /* Extra padding at bottom for overlap effect */
            text-align: center;
            position: relative;
        }
        .page-hero h1 {
            color: var(--secondary-color);
            font-size: 3.5em;
            margin-bottom: 15px;
        }
        .page-hero p {
            color: var(--light-grey);
            font-size: 1.3em;
            max-width: 900px;
            margin: 0 auto 30px;
        }

        .form-section-wrapper {
            position: relative;
            z-index: 50; /* Bring it above the hero section */
            margin-top: -80px; /* Overlap with hero section */
            padding-bottom: 80px;
        }

        .form-card-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: var(--shadow-light);
            padding: 40px;
            border: 1px solid #ddd;
        }
        
        /* Tab Navigation Styling */
        .tab-nav {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light-grey);
        }
        .tab-button {
            background-color: var(--light-grey);
            color: var(--primary-color) !important;
            border: none;
            padding: 10px 20px;
            font-size: 1.1em;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .tab-button.active, .tab-button:hover {
            background-color: var(--secondary-color);
            color: var(--white) !important;
            box-shadow: 0 4px 10px rgba(255, 140, 0, 0.4);
        }
        
        /* Form Styling */
        .form-content {
            padding: 20px;
            border: 1px dashed var(--border-color);
            border-radius: 10px;
            background-color: #fcfcfc;
        }
        .form-content h3 {
            font-size: 1.6em;
            color: var(--primary-color);
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid var(--light-grey);
        }
        .form-content p.subtitle {
            font-size: 0.95em;
            color: var(--dark-grey);
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--primary-color);
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1em;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: var(--white);
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: var(--secondary-color);
            outline: none;
            box-shadow: 0 0 5px rgba(255, 140, 0, 0.4);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .message-box {
            display: none;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
            border: 1px solid transparent;
            font-weight: 600;
            text-align: center;
        }

        /* Value Proposition Section (Adjusted) */
        .values-section {
            background-color: var(--light-grey);
            padding: 60px 0;
            text-align: center;
        }
        .values-section h2 {
            font-size: 2.5em;
            margin-bottom: 40px;
        }
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        .value-item {
            padding: 30px;
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow-light);
            text-align: center;
            border-bottom: 4px solid var(--secondary-color);
            transition: transform 0.3s;
        }
        .value-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        .value-item .icon {
            font-size: 3em;
            color: var(--secondary-color);
            margin-bottom: 15px;
            display: inline-block;
        }
        .value-item h4 {
            font-size: 1.4em;
            margin-bottom: 10px;
        }
        .value-item p {
            font-size: 1em;
            color: var(--dark-grey);
            margin: 0;
        }

        /* Mobile Adjustments */
        @media (max-width: 600px) {
            .page-hero h1 { font-size: 2.5em; }
            .page-hero p { font-size: 1em; }
            .form-card-container { padding: 25px; }
            .tab-nav { flex-direction: column; gap: 10px; }
            .tab-button { width: 100%; }
        }

        /* --- Footer Styles (Consistent) --- */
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
        footer a:hover {
            color: var(--secondary-color) !important;
            padding-left: 5px;
        }
        footer .social-icons-container {
            margin-top: 15px;
            display: flex; 
            align-items: center;
        }
        footer .social-icons-container a {
            display: inline-flex; justify-content: center; align-items: center;
            width: 38px; height: 38px;
            border: 2px solid var(--white);
            border-radius: 50%;
            margin-right: 12px;
            font-size: 1.2em;
            color: var(--white) !important; 
        }
        footer .social-icons-container a:hover {
            background-color: var(--secondary-color); 
            border-color: var(--secondary-color);
        }
        @media (max-width: 600px) {
            .footer-grid { grid-template-columns: 1fr; text-align: center; }
        }
        /* --- End Footer Styles --- */
        
    </style>
</head>
<body>
    <?php
include 'includes/header.php';
?>
    
    <main>
        <!-- PAGE HERO SECTION -->
        <section class="page-hero">
            <div class="container">
                <h1>Apna Future ZI-ENGINEER ke Saath Banayein</h1>
                <p>Hum sirf repairs nahi karte, hum Karachi ki behtareen maintenance team bana rahe hain. Humare saath jud kar ya partnership karke ek naya standard set karein.</p>
            </div>
        </section>

        <!-- APPLICATION & PARTNERSHIP FORMS (MODERN CARD) -->
        <div class="form-section-wrapper">
            <div class="container">
                <div class="form-card-container">
                    <!-- Tab Buttons -->
                    <div class="tab-nav">
                        <button class="tab-button active" onclick="showTab('jobs')">🛠️ Job Application (Team Member)</button>
                        <button class="tab-button" onclick="showTab('partners')">🤝 Partner With Us (Corporate)</button>
                    </div>

                    <!-- Form Content Containers -->

                    <!-- 1. JOB APPLICATION FORM -->
                    <div id="jobs" class="tab-content form-content">
                        <h3>Join Our Expert Team</h3>
                        <p class="subtitle">Agar aap technical field mein maharat rakhte hain aur ek behtar career chahte hain, toh yeh form fill karein.</p>
                        
                        <form action="https://formsubmit.co/zafar64485@gmail.com" method="POST" id="job-form">
                            <div class="form-group">
                                <label for="job-name">Aapka Poora Naam *</label>
                                <input type="text" id="job-name" required placeholder="Maslan: Ali Raza">
                            </div>
                            <div class="form-group">
                                <label for="job-number">Contact Number *</label>
                                <input type="tel" id="job-number" required placeholder="Example: 03XX-XXXXXXX">
                            </div>
                            <div class="form-group">
                                <label for="job-skill">Aapki Field (Skill) *</label>
                                <select id="job-skill" required>
                                    <option value="">-- Choose Field --</option>
                                    <option value="AC Technician">AC Technician</option>
                                    <option value="Electrician">Electrician</option>
                                    <option value="Plumber">Plumber</option>
                                    <option value="IT Technician">IT/Gadget Repair Technician</option>
                                    <option value="Civil/Tiler">Civil Works/Tiler</option>
                                    <option value="Office Staff/Support">Office Staff/Support</option>
                                    <option value="Other">Doosri Field</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="job-experience">Experience (Years) *</label>
                                <input type="number" id="job-experience" required min="0" max="50" placeholder="Maslan: 5 years">
                            </div>
                            <div class="form-group">
                                <label for="job-message">Apne baare mein bataiye (Optional)</label>
                                <textarea id="job-message" rows="3" placeholder="Apni khaas skills ya pichle project ki tafseel."></textarea>
                            </div>
                            
                            <button type="submit" class="cta-button" style="width: 100%;">Submit Application &rarr;</button>
                            <div id="job-message-box" class="message-box"></div>
                        </form>
                    </div>
                    
                    <!-- 2. PARTNERSHIP FORM (Hidden by default) -->
                    <div id="partners" class="tab-content form-content" style="display: none;">
                        <h3>Corporate & Business Collaboration</h3>
                        <p class="subtitle">Material Supply, Corporate Contracts ya Investment ke liye hum se raabta karein.</p>
                        
                        <form action="https://formsubmit.co/zafar64485@gmail.com" method="POST" id="partner-form">
                            <div class="form-group">
                                <label for="partner-company">Company/Organization Name *</label>
                                <input type="text" id="partner-company" required placeholder="Maslan: XYZ Supplies">
                            </div>
                            <div class="form-group">
                                <label for="partner-name">Contact Person Name *</label>
                                <input type="text" id="partner-name" required placeholder="Maslan: Ahmed Khan">
                            </div>
                            <div class="form-group">
                                <label for="partner-email">Official Email *</label>
                                <input type="email" id="partner-email" required placeholder="Maslan: name@company.com">
                            </div>
                            <div class="form-group">
                                <label for="partner-interest">Interest Area *</label>
                                <select id="partner-interest" required>
                                    <option value="">-- Choose Interest --</option>
                                    <option value="Material Supply (AC/Electrical)">Material Supply (AC/Electrical)</option>
                                    <option value="Corporate Maintenance Contract">Corporate Maintenance Contract</option>
                                    <option value="Marketing/Services Partnership">Marketing/Services Partnership</option>
                                    <option value="Investment Inquiry">Investment Inquiry</option>
                                    <option value="Other">Doosra Maqsad</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="partner-message">Apni Partnership Proposal Detail mein likhiye *</label>
                                <textarea id="partner-message" rows="5" required placeholder="Proposal ke bare mein mukammal tafseel yahan likhein."></textarea>
                            </div>
                            
                            <button type="submit" class="cta-button cta-secondary" style="width: 100%;">Send Proposal &rarr;</button>
                            <div id="partner-message-box" class="message-box"></div>
                        </form>
                    </div>
                    
                </div>
            </div>
        </div>

        <!-- VALUE PROPOSITION SECTION -->
        <section class="values-section">
            <div class="container">
                <h2>Why ZI-ENGINEER is the Right Choice?</h2>
                <div class="values-grid">
                    <div class="value-item">
                        <div class="icon">🏆</div>
                        <h4>Commitment to Quality</h4>
                        <p>Har kaam mein excellence ka wada, jahan safety aur professionalism pehli tarjeeh hai.</p>
                    </div>
                    <div class="value-item">
                        <div class="icon">💰</div>
                        <h4>Competitive Pay & Benefits</h4>
                        <p>Mehnat ka sahi ajar, waqt par tankha aur behtareen incentives (bonuses) ka intezaam.</p>
                    </div>
                    <div class="value-item">
                        <div class="icon">🎓</div>
                        <h4>Continuous Development</h4>
                        <p>Industry ke latest tools aur techniques ki training tak aasaan rasai (access).</p>
                    </div>
                </div>
            </div>
        </section>

    </main>
<?php
include 'includes/footer.php';
?>

    <script>
        // Function to handle tab switching
        function showTab(tabName) {
            // Hide all tab content
            const tabContents = document.querySelectorAll('.tab-content');
            tabContents.forEach(content => content.style.display = 'none');

            // Deactivate all buttons
            const tabButtons = document.querySelectorAll('.tab-button');
            tabButtons.forEach(button => button.classList.remove('active'));

            // Show the selected tab content
            document.getElementById(tabName).style.display = 'block';

            // Activate the corresponding button
            document.querySelector(`.tab-button[onclick*="'${tabName}'"]`).classList.add('active');
        }

        // Initialize to show the Job Application tab
        window.onload = function() {
            showTab('jobs'); 
        };

        // --- Form Submission Handlers (Temporary, will use Firestore later) ---

        const jobForm = document.getElementById('job-form');
        const partnerForm = document.getElementById('partner-form');

        /**
         * Generic function to display a confirmation message.
         * @param {HTMLElement} boxElement - The message box element.
         * @param {string} name - The name of the applicant/partner (or company).
         * @param {string} type - The type of submission (Application/Proposal).
         */
        function showConfirmation(boxElement, name, type) {
            boxElement.style.backgroundColor = '#e8f7e9'; 
            boxElement.style.color = '#1b5e20';
            boxElement.style.borderColor = '#c8e6c9';
            boxElement.style.display = 'block';
            boxElement.innerHTML = `Shukriya, **${name}**! Aapka ${type} successfully submit ho gaya hai. Hum jald hi aapse raabta kareinge.`;
            
            setTimeout(() => {
                boxElement.style.display = 'none';
            }, 7000);
        }


        // 1. Job Application Handler
        jobForm.addEventListener('submit', function(event) {
            event.preventDefault(); 
            
            const name = document.getElementById('job-name').value;
            // NOTE: Yeh data real-world mein Firestore mein save hoga.
            
            console.log(`Job Application Submitted: Name=${name}, Skill=${document.getElementById('job-skill').value}`);
            showConfirmation(document.getElementById('job-message-box'), name, 'Application');
            
            jobForm.reset();
        });

        // 2. Partnership Proposal Handler
        partnerForm.addEventListener('submit', function(event) {
            event.preventDefault(); 
            
            const company = document.getElementById('partner-company').value;
            // NOTE: Yeh data real-world mein Firestore mein save hoga.
            
            console.log(`Partnership Proposal Submitted: Company=${company}, Contact=${document.getElementById('partner-name').value}`);
            showConfirmation(document.getElementById('partner-message-box'), company, 'Proposal');
            
            partnerForm.reset();
        });

    </script>
</body>
</html>
