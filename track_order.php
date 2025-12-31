<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Order | ZI-ENGINEER</title>
    <script type="module">
        // --- Firebase Imports ---
        import { initializeApp } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-app.js";
        import { getAuth, signInAnonymously, signInWithCustomToken, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-auth.js";
        import { getFirestore, doc, getDoc, setLogLevel } from "https://www.gstatic.com/firebasejs/11.6.1/firebase-firestore.js";
        
        // --- Global Firebase Variables (Mandatory Canvas Setup) ---
        const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
        const firebaseConfig = typeof __firebase_config !== 'undefined' ? JSON.parse(__firebase_config) : null;
        const initialAuthToken = typeof __initial_auth_token !== 'undefined' ? __initial_auth_token : null;

        let db;
        let auth;
        // setLogLevel('Debug'); // Debugging ke liye isay uncomment kar sakte hain

        // Function to initialize Firebase and sign in
        async function initializeFirebase() {
            try {
                if (firebaseConfig) {
                    const app = initializeApp(firebaseConfig);
                    db = getFirestore(app);
                    auth = getAuth(app);

                    // Authentication: Custom Token ya Anonymous Sign In
                    if (initialAuthToken) {
                        await signInWithCustomToken(auth, initialAuthToken);
                        console.log("Signed in with custom token.");
                    } else {
                        await signInAnonymously(auth);
                        console.log("Signed in anonymously.");
                    }
                } else {
                    console.error("Firebase config is missing.");
                }
            } catch (error) {
                console.error("Firebase initialization or sign-in failed:", error);
                // Status message dikha sakte hain agar initialization fail ho jaye
            }
        }

        // --- UI Update Helper Functions ---

        // Progress bar aur message ko reset karta hai
        function resetUI() {
            document.getElementById('status-message').innerHTML = '<p>Apne Order ID se status check karein.</p>';
            const steps = document.querySelectorAll('.progress-container .step');
            steps.forEach(step => step.classList.remove('active'));
            document.getElementById('status-details').style.display = 'none';
        }

        // Order status ke hisaab se UI ko update karta hai
        function updateUI(orderData) {
            const statusHistory = orderData.statusHistory || {};
            const currentStatus = orderData.status || 'Unknown';
            const orderDate = orderData.date || 'N/A';
            
            // Status Message Update
            document.getElementById('status-message').innerHTML = `
                <h2>Status: ${currentStatus}</h2>
                <p>Order ID: ${orderData.orderId} | Date: ${orderDate}</p>
            `;

            // Progress Steps Update
            document.getElementById('status-details').style.display = 'flex';
            
            const stepsMap = {
                'Placed': document.querySelector('.step-1'),
                'Confirmed': document.querySelector('.step-2'),
                'In Progress': document.querySelector('.step-3'),
                'Completed': document.querySelector('.step-4')
            };

            // Sabhi steps ko reset karein
            Object.values(stepsMap).forEach(step => step.classList.remove('active'));

            // Status history ke mutabiq steps ko active karein
            if (statusHistory.Placed) stepsMap.Placed.classList.add('active');
            if (statusHistory.Confirmed) stepsMap.Confirmed.classList.add('active');
            if (statusHistory['In Progress']) stepsMap['In Progress'].classList.add('active');
            if (statusHistory.Completed) stepsMap.Completed.classList.add('active');
        }


        // --- Main Order Tracking Logic ---

        // Order status track karne ke liye function
        window.trackOrder = async function() {
            // Default form submission ko rokna agar form use ho raha ho
            event.preventDefault(); 
            
            const orderIdInput = document.getElementById('order-id');
            const orderId = orderIdInput.value.trim().toUpperCase();

            resetUI(); // Pehle UI ko reset karein

            if (!db) {
                document.getElementById('status-message').innerHTML = '<p style="color: red;">Database connection error. Please refresh the page.</p>';
                return;
            }

            if (!orderId) {
                document.getElementById('status-message').innerHTML = '<p style="color: red;">Kripya Order ID darj karein.</p>';
                return;
            }

            try {
                // Public Collection Path: /artifacts/{appId}/public/data/orders/{orderId}
                const docRef = doc(db, `artifacts/${appId}/public/data/orders`, orderId);
                const docSnap = await getDoc(docRef);

                if (docSnap.exists()) {
                    // Order mil gaya, UI update karein
                    const orderData = docSnap.data();
                    updateUI({ ...orderData, orderId });
                    console.log("Order Data:", orderData);
                } else {
                    // Order nahi mila
                    document.getElementById('status-message').innerHTML = `
                        <h2>Order Not Found</h2>
                        <p style="color: red;">Order ID: <strong>${orderId}</strong> database mein nahi mila. Kripya Order ID dobara check karein.</p>
                    `;
                    document.getElementById('status-details').style.display = 'none';
                    console.log("No such order found with ID:", orderId);
                }

            } catch (error) {
                document.getElementById('status-message').innerHTML = '<p style="color: red;">Status check karte waqt koi ghalti hui. Kripya dobara koshish karein.</p>';
                console.error("Error fetching order status:", error);
            }
        };

        // Page load hone par Firebase initialize karein
        initializeFirebase();

    </script>
    <style>
        /* --- THEME COLORS --- */
        :root {
            --primary-color: #000000;      /* Black */
            --secondary-color: #FF8C00;    /* Bright Orange */
            --white: #ffffff;
            --light-grey: #f4f4f4;
            --border-color: #cccccc;
            --dark-grey: #333333;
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
        .container {
            width: 90%;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        /* --- Header --- */
        .page-header h1 {
            color: var(--secondary-color);
            text-align: center;
            font-size: 2.2em;
            margin-bottom: 5px;
        }
        .page-header p {
            text-align: center;
            color: var(--dark-grey);
            margin-bottom: 30px;
        }

        /* --- Tracking Box and Form --- */
        .tracking-box {
            padding: 25px;
            background-color: var(--light-grey);
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .tracking-form {
            display: flex;
            gap: 10px;
        }
        .tracking-form input {
            padding: 12px 15px;
            flex-grow: 1;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1em;
        }
        .tracking-form input:focus {
            border-color: var(--secondary-color);
            outline: none;
        }
        .cta-button {
            background-color: var(--secondary-color);
            color: var(--white);
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            text-transform: uppercase;
            transition: background-color 0.3s ease;
            white-space: nowrap;
        }
        .cta-button:hover {
            background-color: #e57d00; /* Slightly darker orange */
        }
        
        /* --- Status Display --- */
        #status-message {
            text-align: center;
            padding: 20px 0;
            min-height: 80px; /* Space reserved for message */
        }
        #status-message h2 {
            font-size: 1.5em;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        /* --- Progress Bar --- */
        #status-details {
            display: none; /* Default hidden, shown only on successful search */
            margin-top: 30px;
        }
        .progress-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            padding-top: 20px;
            padding-bottom: 20px;
        }
        .progress-bar {
            position: absolute;
            height: 4px;
            width: 85%;
            background: var(--border-color);
            top: 40px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 2;
            position: relative;
            width: 25%; /* To ensure 4 steps take up full space */
        }
        .step-dot {
            width: 18px;
            height: 18px;
            background-color: var(--border-color);
            border-radius: 50%;
            border: 3px solid var(--white);
            transition: background-color 0.3s ease, transform 0.3s ease;
            margin-bottom: 10px;
        }
        .step-label {
            font-size: 0.9em;
            text-align: center;
            font-weight: 500;
            color: var(--dark-grey);
        }

        /* Active State */
        .step.active .step-dot {
            background-color: var(--secondary-color);
            transform: scale(1.1);
        }
        .step.active .step-label {
            color: var(--primary-color);
            font-weight: bold;
        }
        
        /* Custom progress bar fill (using linear gradient as a simple CSS trick) */
        .progress-bar {
            background: linear-gradient(to right, 
                var(--secondary-color) 0%, 
                var(--secondary-color) 0%, 
                var(--border-color) 0%, 
                var(--border-color) 100%
            );
            transition: width 0.5s ease;
        }
        .step-4.active ~ .progress-bar { background: linear-gradient(to right, var(--secondary-color) 100%, var(--border-color) 100%); }
        .step-3.active ~ .progress-bar { background: linear-gradient(to right, var(--secondary-color) 75%, var(--border-color) 75%); }
        .step-2.active ~ .progress-bar { background: linear-gradient(to right, var(--secondary-color) 50%, var(--border-color) 50%); }
        .step-1.active ~ .progress-bar { background: linear-gradient(to right, var(--secondary-color) 25%, var(--border-color) 25%); }

        /* --- Responsive Design --- */
        @media (max-width: 600px) {
            .container { margin: 20px auto; padding: 15px; }
            .page-header h1 { font-size: 1.8em; }
            .tracking-form { flex-direction: column; gap: 0; }
            .tracking-form input, .tracking-form .cta-button { width: 100%; }
            .tracking-form .cta-button { margin-top: 10px; }
            .progress-container { flex-wrap: wrap; }
            .progress-bar { display: none; }
            .step { width: 100%; text-align: left; margin-bottom: 15px; flex-direction: row; align-items: flex-start; }
            .step-dot { margin: 0 15px 0 0; display: inline-block; vertical-align: middle; }
            .step-label { display: inline-block; vertical-align: middle; }
        }
        
    </style>
</head>
<body>
    <div class="container">
        <header class="page-header">
            <h1>&zwnj;📅 Order Status Check Karein</h1>
            <p>Apna unique Order ID daalein taake hum aapko service ka **live status** bata sakein.</p>
        </header>

        <!-- Tracking Form Box -->
        <div class="tracking-box">
            <form class="tracking-form" onsubmit="trackOrder()">
                <input type="text" id="order-id" placeholder="MASLAN: ZIE-123456" required>
                <button type="submit" class="cta-button">
                    <span style="font-size: 1.2em; vertical-align: middle;">🔍</span> STATUS TRACK KAREIN
                </button>
            </form>
        </div>

        <!-- Status Message Box -->
        <div id="status-message">
            <p>Apne Order ID se status check karein.</p>
        </div>

        <!-- Order Details/Progress Bar -->
        <div id="status-details">
            <div class="progress-container">
                
                <!-- Step 1: Order Placed -->
                <div class="step step-1">
                    <span class="step-dot"></span>
                    <span class="step-label">Order Placed<br><small>Aapka order submit ho gaya.</small></span>
                </div>
                
                <!-- Step 2: Order Confirmed -->
                <div class="step step-2">
                    <span class="step-dot"></span>
                    <span class="step-label">Confirmed<br><small>Team ne details dekh li hain.</small></span>
                </div>
                
                <!-- Step 3: In Progress -->
                <div class="step step-3">
                    <span class="step-dot"></span>
                    <span class="step-label">In Progress<br><small>Kaam shuru ho chuka hai.</small></span>
                </div>
                
                <!-- Step 4: Completed -->
                <div class="step step-4">
                    <span class="step-dot"></span>
                    <span class="step-label">Completed<br><small>Aapka kaam poora ho gaya.</small></span>
                </div>

                <!-- Progress Bar Line -->
                <div class="progress-bar"></div>
            </div>
        </div>

    </div>
</body>
</html>
