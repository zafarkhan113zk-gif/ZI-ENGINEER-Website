<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services | ZI-ENGINEER Maintenance & Solutions</title>
    <style>
        /* --- THEME COLORS (Orange & Black Focus) --- */
        :root {
            --primary-color: #000000;      /* Black for Text/Headers */
            --secondary-color: #FF8C00;    /* Bright Orange for CTAs/Buttons */
            --white: #ffffff;             /* White Backgrounds */
            --light-grey: #f4f4f4;        /* Light Grey for Section separation */
            --border-color: #cccccc;
            --dark-grey: #333333;
            --success-color: #28a745;      /* Green for checkmarks */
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
        .cta-secondary {
            background-color: var(--dark-grey);
            color: var(--white) !important;
        }
        .cta-secondary:hover { 
            background-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        
        /* --- SERVICES PAGE SPECIFIC STYLES --- */
        .page-hero {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 80px 0;
            text-align: center;
        }
        .page-hero h1 {
            color: var(--secondary-color);
            font-size: 3em;
            margin-bottom: 15px;
        }
        .page-hero p {
            color: var(--light-grey);
            font-size: 1.2em;
            max-width: 800px;
            margin: 0 auto;
        }
        
        /* Service Hub Layout */
        .service-hub-section {
            padding: 60px 0;
        }

        .service-hub-container {
            display: flex;
            background: var(--light-grey);
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            min-height: 600px;
            overflow: hidden; /* For rounded corners */
        }
        
        /* Left Panel: Tab Navigation */
        .service-nav {
            flex: 0 0 300px; /* Fixed width for desktop */
            background-color: var(--white);
            border-right: 1px solid var(--border-color);
            padding: 20px 0;
        }

        .nav-button {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 20px 25px;
            text-align: left;
            border: none;
            border-left: 5px solid transparent;
            background: none;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s, border-left-color 0.3s, color 0.3s;
        }
        
        .nav-button .icon-tab {
            font-size: 1.5em;
            margin-right: 15px;
        }
        
        .nav-button:hover {
            background-color: #f0f0f0;
        }

        .nav-button.active {
            background-color: #fff7ee; /* Light orange background */
            border-left-color: var(--secondary-color);
            color: var(--primary-color);
        }
        
        /* Right Panel: Detail Content */
        .service-details-area {
            flex: 1;
            padding: 40px;
            background-color: var(--light-grey);
        }
        
        .service-content {
            display: none; /* Hidden by default */
            animation: fadeIn 0.5s ease-out;
        }
        
        .service-content.active {
            display: block;
        }

        .service-content h2 {
            font-size: 2.5em;
            color: var(--primary-color);
            margin-bottom: 20px;
            border-bottom: 3px solid var(--secondary-color);
            padding-bottom: 5px;
            display: inline-block;
        }
        
        .service-content p {
            font-size: 1.1em;
            color: var(--dark-grey);
            margin-bottom: 30px;
        }
        
        .service-content h3 {
            color: var(--secondary-color);
            font-size: 1.5em;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        .service-content ul {
            list-style: none;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }
        
        .service-content ul li {
            background-color: var(--white);
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            color: var(--primary-color);
            display: flex;
            align-items: flex-start;
            font-weight: 500;
        }
        
        .service-content ul li::before {
            content: '✓';
            color: var(--success-color); 
            font-weight: bold;
            font-size: 1.2em;
            margin-right: 10px;
            line-height: 1;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Mobile adjustments */
        @media (max-width: 900px) {
            .service-hub-container {
                flex-direction: column;
            }
            .service-nav {
                flex: none;
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border-color);
                padding: 10px 0;
            }
            .nav-button {
                justify-content: center;
                border-left: none;
                border-bottom: 3px solid transparent;
                padding: 15px 10px;
            }
            .nav-button.active {
                border-left-color: transparent;
                border-bottom-color: var(--secondary-color);
            }
            .service-details-area {
                padding: 20px;
            }
        }
        
        /* --- Footer Styles (Kept Consistent) --- */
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
                <h1>Service Solutions in Karachi</h1>
                <p>Humari 360-degree maintenance services ko explore karein. Apni zaroorat ke mutabiq service chunein aur dekhein ke hum aapki kis tarah madad kar sakte hain.</p>
            </div>
        </section>

        <!-- SERVICE HUB SECTION: TABBED INTERFACE -->
        <section class="service-hub-section">
            <div class="container">
                <h2 style="text-align: center; font-size: 2.2em; margin-bottom: 30px;">Choose Your Expert Service</h2>

                <div class="service-hub-container">
                    <!-- 1. LEFT PANEL: NAVIGATION TABS -->
                    <div class="service-nav" id="service-nav">
                        <!-- Navigation buttons will be inserted by JavaScript -->
                    </div>
                    
                    <!-- 2. RIGHT PANEL: DETAIL CONTENT -->
                    <div class="service-details-area" id="service-details-area">
                        <!-- Content will be inserted by JavaScript -->
                    </div>
                </div>
                
            </div>
        </section>
        
        <!-- CONTACT CTA -->
        <section class="contact-cta-banner" style="margin-top: 0; padding: 40px 0; background-color: var(--primary-color);">
            <div class="container" style="text-align: center;">
                <h2 style="font-size: 2em; color: var(--secondary-color);">Book Your Service Today</h2>
                <p style="text-align: center; color: var(--light-grey); margin-bottom: 30px;">Fauran booking ke liye call karein ya online form fill karein.</p>
                <a href="tel:+923142223454" class="cta-button">Call: +92-314-222-3454</a>
                <a href="index.html#quick-book" class="cta-button cta-secondary" style="margin-left: 10px;">Online Booking Form &rarr;</a>
            </div>
        </section>

    </main>
<?php
include 'includes/footer.php';
?>

    <script>
        // --- Service Data Array ---
        const serviceData = [
            {
                id: 'ac',
                icon: '❄️',
                title: 'AC & HVAC Maintenance',
                shortDesc: 'Full installation, deep cleaning, gas charging, and specialized repair for all AC systems.',
                longDesc: 'Garmiyon mein aapka comfort hamari zimmedari hai. Hum har qisam ke AC aur HVAC systems ki comprehensive service, repair aur installation provide karte hain, jisse performance behtar aur bijli ki khapat kam ho. Hum Split, Window, aur Central AC units mein expert hain.',
                features: [
                    'Deep Coil Cleaning & Servicing',
                    'Gas Leak Detection & Refilling',
                    'Compressor & Fan Repair',
                    'New Unit Installation (Split/Central)',
                    'Annual Maintenance Contracts (AMC)'
                ]
            },
            {
                id: 'electrician',
                icon: '⚡',
                title: 'Electrician Services',
                shortDesc: 'Certified electricians for wiring repair, short-circuit fixing, and panel board installation.',
                longDesc: 'Bijli ki har choti-bari pareshani ke liye humare certified electricians haazir hain. Hum safety aur reliability ko pehle rakhte hain, aapki wiring aur electrical systems ko ISO standards ke mutabiq theek karte hain. Short-circuit se bachao aur naye connections ki installation.',
                features: [
                    'Short-Circuit Troubleshooting',
                    'New Wiring & Rewiring',
                    'Distribution Board/Panel Installation',
                    'Light Fixtures & Fan Installation',
                    'Emergency Power Failures'
                ]
            },
            {
                id: 'plumbing',
                icon: '💧',
                title: 'Plumbing Solutions',
                shortDesc: 'Expert solutions for leaking pipes, drainage issues, water tank services, and fixture installation.',
                longDesc: 'Leaking pipes, jammed drains, ya naya sanitary system install karna ho, humare plumbers expert hain. Water wastage aur damage ko rokiye aur lambe arse tak chalne wale solutions hasil karein. Hum har qisam ke commercial aur residential plumbing issues hal karte hain.',
                features: [
                    'Leak Detection & Pipe Repair',
                    'Drain & Sewer Line Cleaning',
                    'Water Tank Installation & Repair',
                    'Geyser Installation & Maintenance',
                    'Faucets, Taps & Fixtures Repair'
                ]
            },
            {
                id: 'it',
                icon: '💻',
                title: 'IT, Screen & Gadget Repair',
                shortDesc: 'Repair and maintenance for laptops, desktops, screens, CCTV, and network setup.',
                longDesc: 'Hum mechanical ke saath-saath electronic devices ki repair aur maintenance bhi karte hain. Aapke office aur ghar ke gadgets ko theek rakhte hain aur network issues ko hal karte hain. Humara focus quick diagnosis aur reliable repair par hota hai.',
                features: [
                    'Laptop/Desktop Hardware Repair',
                    'Screen & LCD Replacement',
                    'Software Troubleshooting & OS Install',
                    'CCTV Camera Setup & Repair',
                    'Network Cabling & Wifi Setup'
                ]
            },
            {
                id: 'carpentry',
                icon: '🔨',
                title: 'Carpentry & Woodwork',
                shortDesc: 'Skilled woodwork for door repair, custom cabinets, furniture assembly, and polishing.',
                longDesc: 'Doors, windows, aur furniture ki repair ho ya custom wood projects, humare skilled carpenters best finishing dete hain. Hum har qisam ke wood work mein maharat rakhte hain, aapke ghar ko behtar banate hain.',
                features: [
                    'Door & Window Repair/Installation',
                    'Custom Cabinet Making',
                    'Furniture Assembly & Polishing',
                    'Hinges & Locks Replacement',
                    'Wood Treatment & Maintenance'
                ]
            },
            {
                id: 'civil',
                icon: '🧱',
                title: 'Civil Works & Tiling',
                shortDesc: 'Minor civil repairs, plastering, floor/wall tiling installation, and finishing works.',
                longDesc: 'Minor civil repairs aur renovation projects ke liye ZI-ENGINEER par bharosa karein. Quality tiles aur finishing ki guarantee. Hum aapke ghar aur office ki banawat ko naya roop dete hain, chahe woh plastering ho ya floor tiling.',
                features: [
                    'Wall Plastering & Repair',
                    'Floor & Wall Tiling Installation',
                    'Minor Construction & Demolition',
                    'Grout Cleaning & Sealing',
                    'Paint & Finishing Works'
                ]
            }
        ];

        const serviceNav = document.getElementById('service-nav');
        const serviceDetailsArea = document.getElementById('service-details-area');

        /**
         * Renders the navigation buttons and detail content blocks.
         */
        function initializeServiceHub() {
            let navHtml = '';
            let detailHtml = '';

            serviceData.forEach((service, index) => {
                // 1. Navigation Button HTML
                navHtml += `
                    <button class="nav-button" data-id="${service.id}" onclick="openServiceTab('${service.id}')">
                        <span class="icon-tab">${service.icon}</span> ${service.title}
                    </button>
                `;

                // 2. Detail Content HTML
                const featuresHtml = service.features.map(feature => `<li>${feature}</li>`).join('');
                detailHtml += `
                    <div class="service-content" id="content-${service.id}">
                        <h2>${service.icon} ${service.title}</h2>
                        <p>${service.longDesc}</p>
                        
                        <h3>Khasusi Khidmaat (Key Features):</h3>
                        <ul>
                            ${featuresHtml}
                        </ul>
                        
                        <a href="index.html#quick-book" class="cta-button" style="margin-top: 30px;">Book This Service Now &rarr;</a>
                    </div>
                `;
            });

            serviceNav.innerHTML = navHtml;
            serviceDetailsArea.innerHTML = detailHtml;
            
            // Open the first tab by default
            if (serviceData.length > 0) {
                openServiceTab(serviceData[0].id);
            }
        }

        /**
         * Switches the active tab and displays the corresponding content.
         * @param {string} id - The ID of the service to open.
         */
        function openServiceTab(id) {
            // Remove active class from all buttons and content
            document.querySelectorAll('.nav-button').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.service-content').forEach(content => content.classList.remove('active'));

            // Add active class to the selected button and content
            const activeButton = document.querySelector(`.nav-button[data-id="${id}"]`);
            const activeContent = document.getElementById(`content-${id}`);

            if (activeButton) {
                activeButton.classList.add('active');
            }
            if (activeContent) {
                activeContent.classList.add('active');
            }
        }

        // Initialize the page on load
        window.onload = function() {
            initializeServiceHub();
        };

    </script>
</body>
</html>
