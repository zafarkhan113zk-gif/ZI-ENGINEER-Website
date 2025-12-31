<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | ZI-ENGINEER</title>
    <style>
        /* --- THEME COLORS (Orange & Black Focus) --- */
        :root {
            --primary-color: #000000;      /* Black for Text/Headers */
            --secondary-color: #FF8C00;    /* Bright Orange for CTAs/Buttons */
            --white: #ffffff;             /* White Backgrounds */
            --light-grey: #f4f4f4;        /* Light Grey for Section separation */
            --border-color: #cccccc;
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
            background-color: var(--light-grey);
            line-height: 1.6;
        }
        a { text-decoration: none; }
        


        /* --- Contact Form Styling --- */
        .contact-section { padding: 50px 0 20px 0; background-color: var(--light-grey); }
        .contact-form-container { 
            max-width: 600px; margin: 0 auto; padding: 30px; background: var(--white); border-radius: 10px; 
            box-shadow: 0 8px 25px rgba(0,0,0,0.15); border-top: 5px solid var(--secondary-color); 
        }
        .contact-form-container input, .contact-form-container textarea, .contact-form-container select { 
            width: 100%; padding: 15px; margin-bottom: 15px; border: 1px solid var(--border-color); border-radius: 5px; font-size: 1em;
        }
        .contact-form-container button { 
            background-color: var(--secondary-color); color: var(--white); padding: 15px; border: none; border-radius: 5px; 
            font-size: 1.1em; font-weight: bold; cursor: pointer; transition: background-color 0.3s;
        }
        .contact-form-container button:hover { background-color: #e67e00; }
        
        /* --- Map Section --- */
        .map-section { padding: 40px 0; background-color: var(--white); text-align: center; }
        .map-container {
            width: 100%; height: 400px; margin-top: 20px; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;
        }
        .map-container iframe { width: 100%; height: 100%; border: none; }
        .address-box { background-color: var(--light-grey); padding: 20px; border-radius: 8px; margin-top: 30px; }

        /* --- Footer Styling --- */
        footer { 
            background-color: var(--primary-color); 
            color: var(--white); 
            padding: 30px 0; 
            font-size: 0.9em;
        }
        .footer-grid {
            display: grid;
            /* Adjusted for better packing (5 sections: About, Quick, 2 Services, Contact) */
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); 
            gap: 20px;
            text-align: left;
        }
        footer h4 {
            color: var(--secondary-color); /* Orange headings in footer */
            margin-bottom: 15px;
            font-size: 1.1em;
        }
        footer a, footer p, footer div {
            color: var(--light-grey) !important;
            display: block;
            margin-bottom: 5px;
        }
        
        /* --- SOCIAL MEDIA ICON STYLING --- */
        footer .social-icons-container {
            /* Container for the Follow Us text and icons */
            margin-top: 15px;
            display: flex; 
            align-items: center;
        }

        footer .social-icons-container span {
            /* Style for 'Follow Us' text */
            color: var(--white) !important; 
            font-weight: bold; 
            margin-right: 15px;
            font-size: 1em;
        }

        footer .social-icons-container a {
            /* Style for the White Circle Icon */
            display: inline-flex;
            justify-content: center;
            align-items: center;
            
            width: 38px;      /* Circle size */
            height: 38px;
            
            border: 2px solid var(--white); /* White border for the circle */
            border-radius: 50%; /* Makes it a circle */
            
            margin-right: 12px;
            font-size: 1.2em; /* Size of the letter/icon inside */
            color: var(--white) !important; 
            transition: background-color 0.3s, border-color 0.3s;
        }

        footer .social-icons-container a:hover {
            background-color: var(--secondary-color); /* Orange hover effect */
            border-color: var(--secondary-color);
        }
        /* --- END SOCIAL MEDIA ICON STYLING --- */


        /* Mobile Adjustments for Footer */
        @media (max-width: 600px) {
            .footer-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }
            footer h4 { margin-top: 20px; }
            footer p, footer a, footer div { margin-bottom: 10px; }
            /* Center social icons on mobile */
            footer .social-icons-container {
                justify-content: center;
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>
    <?php
include 'includes/header.php';
?>
    
    <main style="margin-top: 80px">
        <section class="contact-section">
            <div class="container">
                <h1 style="color: var(--primary-color);">Request a Quote or Site Inspection</h1>
                
                <div class="contact-form-container">
                    <!-- IMPORTANT: The form is already using FormSubmit.co to send emails to zafar64485@gmail.com. -->
                    <!-- FOR ACTIVATION: After the first test submission, FormSubmit will send a confirmation email to zafar64485@gmail.com. -->
                    <!-- YOU MUST CLICK THE LINK in that email to activate the form and start receiving messages. -->
                    <form action="https://formsubmit.co/zafar64485@gmail.com" method="POST">
                        
                        <!-- FormSubmit Hidden Field: Prevents "I am not a robot" on first few submissions -->
                        <input type="hidden" name="_captcha" value="false">
                        <!-- FormSubmit Hidden Field: Sets the Subject Line for the email -->
                        <input type="hidden" name="_subject" value="New Service Request from ZI-ENGINEER Website!">

                        <input type="text" name="name" placeholder="Your Full Name / Company Name" required>
                        <input type="email" name="email" placeholder="Your Email Address" required>
                        <input type="tel" name="phone" placeholder="Your Phone Number" required>
                        
                        <select name="subject" required>
                            <option value="" disabled selected>I am interested in...</option>
                            <option value="Instant Booking">Instant Service Booking</option>
                            <option value="AMC Site Inspection">Corporate AMC Site Inspection</option>
                            <option value="Partnership Query">Partnership / Work With Us</option>
                            <option value="General Query">General Inquiry</option>
                        </select>
                        
                        <textarea name="message" placeholder="Please describe your requirement in detail..."></textarea>
                        
                        <button type="submit">Send Message</button>
                    </form>
                </div>
            </div>
        </section>

        <section class="map-section">
            <div class="container">
                <h2 style="color: var(--primary-color); margin-bottom: 5px;">Visit Our Head Office</h2>
                <p>We are ready to serve the entire Karachi region and beyond.</p>

                <div class="map-container">
                    <!-- MAP IS NOW WORKING (USING KARACHI DEMO MAP) -->
                    <!-- Kripya neeche di gayi 'src' ko apni Google Maps ki asli embed code se badlein (Address: Bohrapir, Karachi) -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d231572.238478479!2d67.12932269557404!3d24.8784346584065!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e061521f759%3A0x1d69614a1c5b4d79!2sKarachi%2C%20Sindh%2C%20Pakistan!5e0!3m2!1sen!2sus!4v1633512345678!5m2!1sen!2sus" 
                            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <div class="address-box">
                    <h3 style="color: var(--primary-color);">Head Office Address</h3>
                    <p style="color: var(--primary-color); font-weight: 500;">Bohrapir, Karachi, Sindh, Pakistan</p>
                    <p style="color: var(--primary-color);">Email: zafar64485@gmail.com</p>
                </div>
            </div>
        </section>
    </main>

<?php
include 'includes/footer.php';
?>   
</body>
</html>
