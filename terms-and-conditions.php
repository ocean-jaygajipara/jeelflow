<?php
include('root/config.php');
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?php echo SITE_TITLE; ?> | Terms &amp; Conditions</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Terms and Conditions for JeelFlow Partner">
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo SITE_URL; ?>image/ring.png">
    <!-- Bootstrap Css -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <!-- Icons Css -->
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
    <!-- App Css -->
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f3f3f9;
            font-family: 'Poppins', sans-serif;
        }

        .pp-wrapper {
            max-width: 900px;
            margin: 50px auto;
            padding: 0 16px 60px;
        }

        .pp-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 48px 52px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.07);
        }

        .pp-card h1 {
            font-size: 1.9rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 4px;
        }

        .pp-card .updated {
            font-size: 0.85rem;
            color: #999;
            margin-bottom: 28px;
            display: block;
        }

        .pp-divider {
            border: none;
            border-top: 2px solid #f0f0f0;
            margin: 28px 0;
        }

        .pp-card h2 {
            font-size: 1.05rem;
            font-weight: 600;
            color: #f49213;
            margin-top: 30px;
            margin-bottom: 10px;
        }

        .pp-card p,
        .pp-card li {
            font-size: 0.91rem;
            color: #555;
            line-height: 1.85;
        }

        .pp-card ul {
            padding-left: 22px;
            margin-bottom: 0;
        }

        .pp-card ul li {
            margin-bottom: 6px;
        }

        .pp-card a {
            color: #f49213;
            text-decoration: none;
        }

        .pp-card a:hover {
            text-decoration: underline;
        }

        .pp-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 0.82rem;
            color: #aaa;
        }

        @media (max-width: 600px) {
            .pp-card {
                padding: 28px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="pp-wrapper">

        <!-- Card -->
        <div class="pp-card">
            <h1>Terms &amp; Conditions</h1>
            <span class="updated">Last Updated: <?php echo date('d-m-Y'); ?></span>

            <p>
                Welcome to <strong>JeelFlow Partner</strong>. By accessing or using the JeelFlow Partner mobile application
                and related services, you agree to comply with and be bound by these Terms &amp; Conditions. If you do not
                agree with any part of these terms, please do not use the application.
            </p>

            <hr class="pp-divider">

            <h2>1. Eligibility &amp; Account Registration</h2>
            <ul>
                <li>You must provide accurate, complete, and current details (including mobile number, name, address, and Aadhar verification details where required).</li>
                <li>Account activation is subject to verification and approval by the administrator.</li>
                <li>You are responsible for maintaining the confidentiality of your account access and OTPs.</li>
            </ul>

            <h2>2. Loyalty Points &amp; Expiry</h2>
            <ul>
                <li>Points are credited to your account based on authorized transactions or point transfers within the JeelFlow Partner program.</li>
                <li>Points may carry an expiration date (auto, manual, or end-of-day as configured by the administrator). Expired points are automatically deducted and cannot be reinstated.</li>
                <li>Points have no cash value and cannot be exchanged for cash.</li>
            </ul>

            <h2>3. Point Sharing</h2>
            <ul>
                <li>Authorized roles may share available, non-expired points with eligible users according to the role hierarchy and state rules.</li>
                <li>Once points are shared, the transaction is recorded in the system and cannot be reversed without administrative approval.</li>
            </ul>

            <h2>4. Gift Requests &amp; Redemption</h2>
            <ul>
                <li>Gift redemption requests can be submitted only when your available (non-expired) point balance meets the required points for the selected gift product.</li>
                <li>All gift requests are subject to verification, availability, and dispatch approval by the administrator.</li>
                <li>Points are deducted upon dispatch/approval of the gift request. Delivery timelines depend on product availability and shipping address accuracy.</li>
            </ul>

            <h2>5. Prohibited Conduct</h2>
            <p>You agree not to:</p>
            <ul>
                <li>Submit false, misleading, or duplicate identity/Aadhar documents.</li>
                <li>Attempt to manipulate points, exploit system bugs, or engage in fraudulent redemptions.</li>
                <li>Share your account or OTP with unauthorized third parties.</li>
            </ul>
            <p>
                Violation of these terms may result in suspension or permanent termination of your account and forfeiture of accumulated points.
            </p>

            <h2>6. Service Availability &amp; Modifications</h2>
            <p>
                We reserve the right to modify, suspend, or discontinue any feature, gift catalog item, point rule, or these Terms &amp; Conditions at any time without prior notice. Continued use of the app constitutes acceptance of the updated terms.
            </p>

            <h2>7. Limitation of Liability</h2>
            <p>
                JeelFlow Partner is provided on an "as is" and "as available" basis. To the fullest extent permitted by law, we are not liable for any indirect, incidental, or consequential damages arising from app usage, service interruptions, or delayed gift deliveries.
            </p>

            <h2>8. Contact Us</h2>
            <p>If you have any questions regarding these Terms &amp; Conditions, please contact us:</p>
            <ul>
                <li><strong>Email:</strong> <a href="mailto:jeelflowpipe@gmail.com">jeelflowpipe@gmail.com</a></li>
            </ul>
        </div>

        <!-- Footer -->
        <div class="pp-footer">
            &copy; <?php echo date('Y'); ?> <?php echo SITE_TITLE; ?>. All rights reserved. &nbsp;|&nbsp;
            Powered by <strong>Ocean Infotech</strong>
        </div>

    </div>

    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

