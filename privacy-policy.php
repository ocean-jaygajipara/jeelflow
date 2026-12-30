<?php
include('root/config.php');
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?php echo SITE_TITLE; ?> | Privacy Policy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Privacy Policy for <?php echo SITE_TITLE; ?>">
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

        .pp-logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .pp-logo img {
            height: 100px;
            max-width: 280px;
            object-fit: contain;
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

        .pp-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 34px;
            font-size: 0.88rem;
            color: #f49213;
            text-decoration: none;
        }

        .pp-back:hover {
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

        <!-- Logo -->
        <div class="pp-logo">
            <a href="index.php">
                <img src="image/jf-logo-dark.png" alt="<?php echo SITE_TITLE; ?>">
            </a>
        </div>

        <!-- Card -->
        <!-- <div class="pp-card">
            <h1>Privacy Policy</h1>
            <span class="updated">Effective Date: <?php echo date('d-m-Y'); ?></span>

            <p>
                This Privacy Policy describes how <strong><?php echo SITE_TITLE; ?></strong> ("we", "our", or "us") collects,
                uses, and shares information about you when you use our CRM application and related mobile application services
                (collectively, the "Services"). By using our Services, you agree to the collection and use of information in
                accordance with this policy.
            </p>

            <hr class="pp-divider">

            <h2>1. Information We Collect</h2>
            <p>We collect the following categories of information:</p>
            <ul>
                <li><strong>Account Information:</strong> Name, username, email address, phone number, and role/designation provided at account creation.</li>
                <li><strong>Authentication Data:</strong> Login credentials (passwords are stored in encrypted form and never transmitted in plain text).</li>
                <li><strong>Location Data:</strong> GPS coordinates captured during login and field activity tracking, with your awareness, to support attendance and route management features.</li>
                <li><strong>Business Activity Data:</strong> Customer records, orders, inquiries, follow-ups, quotations, expenses, and related sales activities you perform within the app.</li>
                <li><strong>Device & Usage Data:</strong> Device model, operating system version, app version, IP address, and in-app activity logs used to ensure service reliability.</li>
                <li><strong>Communication Data:</strong> Messages, notes, or complaint details submitted through the application.</li>
            </ul>

            <h2>2. How We Use Your Information</h2>
            <p>The information we collect is used to:</p>
            <ul>
                <li>Authenticate users and provide secure access to the application.</li>
                <li>Enable core CRM features including customer management, order processing, and follow-up tracking.</li>
                <li>Track field sales executive attendance, location, and daily visit reports.</li>
                <li>Generate business reports, dashboards, and analytics for management.</li>
                <li>Send push notifications, alerts, and operational updates via our notification services.</li>
                <li>Maintain service security, detect unauthorized access, and prevent fraud.</li>
                <li>Improve application performance and user experience through usage analytics.</li>
                <li>Comply with applicable legal and regulatory obligations.</li>
            </ul>

            <h2>3. Location Information</h2>
            <p>
                Our application may request access to your device's precise location. Location data is used solely for
                attendance verification, sales visit tracking, and route management as part of your employment-related
                activities within the organization. Location tracking is only active when the application is in use or
                as configured by your organization's administrator. We do not sell or share location data with third parties.
            </p>

            <h2>4. Sharing of Information</h2>
            <p>We do not sell or rent your personal information. We may share data in the following limited circumstances:</p>
            <ul>
                <li><strong>Within your organization:</strong> Managers and administrators within your company can access data as permitted by role-based access controls.</li>
                <li><strong>Service providers:</strong> Third-party vendors (such as hosting providers and notification services) who process data on our behalf under strict confidentiality terms.</li>
                <li><strong>Legal compliance:</strong> When disclosure is required by law, court order, or government authority.</li>
                <li><strong>Business transfers:</strong> In connection with a merger, acquisition, or sale of company assets, with prior notice to affected users.</li>
            </ul>

            <h2>5. Data Security</h2>
            <p>
                We take the security of your data seriously. We implement industry-standard safeguards including:
            </p>
            <ul>
                <li>Password hashing using secure cryptographic algorithms.</li>
                <li>HTTPS/TLS encryption for all data transmitted between your device and our servers.</li>
                <li>Role-based access controls to limit data access to authorized personnel only.</li>
                <li>Regular security reviews and vulnerability assessments.</li>
            </ul>
            <p>
                Despite these measures, no system is completely secure. We cannot guarantee the absolute security of your
                information and encourage you to use a strong, unique password and keep your credentials confidential.
            </p>

            <h2>6. Data Retention</h2>
            <p>
                We retain your personal information for as long as your account is active or as required to provide our
                Services. Business records (orders, customer data, etc.) are retained in accordance with your organization's
                data retention requirements. Upon account termination, we will delete or anonymize your personal data
                within a reasonable timeframe, unless retention is required by law.
            </p>

            <h2>7. Your Rights and Choices</h2>
            <p>Depending on your location and applicable law, you may have the right to:</p>
            <ul>
                <li><strong>Access:</strong> Request a copy of the personal data we hold about you.</li>
                <li><strong>Correction:</strong> Request correction of inaccurate or incomplete personal data.</li>
                <li><strong>Deletion:</strong> Request deletion of your personal data, subject to legal obligations.</li>
                <li><strong>Restriction:</strong> Request that we restrict processing of your personal data.</li>
                <li><strong>Portability:</strong> Request transfer of your data in a structured, machine-readable format.</li>
                <li><strong>Objection:</strong> Object to processing of your personal data in certain circumstances.</li>
            </ul>
            <p>To exercise any of these rights, please contact your organization's administrator or reach out to us at the contact details below.</p>

            <h2>8. Cookies and Session Data</h2>
            <p>
                Our web application uses session cookies to maintain your authenticated state and user preferences. These
                cookies are strictly necessary for the application to function and expire when you close your browser or log
                out. We do not use advertising cookies or cross-site tracking technologies.
            </p>

            <h2>9. Third-Party Services</h2>
            <p>Our Services may integrate with or link to third-party services, including:</p>
            <ul>
                <li>Firebase Cloud Messaging (FCM) for push notifications.</li>
                <li>Google Maps or similar services for location-based features.</li>
                <li>Payment gateways for order or receipt processing (if applicable).</li>
            </ul>
            <p>
                These third-party services have their own privacy policies. We encourage you to review them as we are not
                responsible for their data practices.
            </p>

            <h2>10. Children's Privacy</h2>
            <p>
                Our Services are intended for use by employees and business users only. We do not knowingly collect personal
                information from individuals under the age of 18. If we become aware that a minor has provided us with personal
                information, we will take steps to delete such information promptly.
            </p>

            <h2>11. Changes to This Privacy Policy</h2>
            <p>
                We may update this Privacy Policy from time to time to reflect changes in our practices or legal requirements.
                When we make significant changes, we will update the "Effective Date" at the top of this page and, where
                appropriate, notify users within the application. Your continued use of the Services after the changes take
                effect constitutes your acceptance of the revised policy.
            </p>

            <h2>12. Contact Us</h2>
            <p>
                If you have any questions, concerns, or requests regarding this Privacy Policy or our data practices, please
                contact us:
            </p>
            <ul>
                <li><strong>Email:</strong> <a href="mailto:jeelflowpipe@gmail.com">jeelflowpipe@gmail.com</a></li>
                <li><strong>Phone:</strong> <a href="tel:+919428446186">+91 94284 46186</a></li>
                <li><strong>Address:</strong> Survey No. 463/464, Opp. Nilkanth Paper Mill, Village: Amreli, Tal.: Paddhari, Dist.: Rajkot</li>
            </ul>

            <a href="index.php" class="pp-back">
                <i class="ri-arrow-left-line"></i> Back to Login
            </a>
        </div> -->

        <div class="pp-card">
    <h1>Privacy Policy</h1>

    <p>
        <strong>JeelFlow Partner</strong> (“we”, “our”, or “us”) respects your privacy and is committed to protecting your personal information.
        This Privacy Policy explains how we collect, use, and safeguard your information when you use our mobile application.
    </p>

    <hr class="pp-divider">

    <h2>1. Information We Collect</h2>
    <p>We may collect the following types of information:</p>

    <h3>a. Personal Information</h3>
    <ul>
        <li>Name</li>
        <li>Mobile number</li>
        <li>Email address (if applicable)</li>
    </ul>

    <h3>b. Usage Data</h3>
    <ul>
        <li>Points earned, redeemed points, and transaction history</li>
        <li>Gift redemption requests</li>
        <li>Point sharing activity between users</li>
        <li>App usage interactions</li>
    </ul>

    <h3>c. Device & Technical Information</h3>
    <ul>
        <li>Device type and model</li>
        <li>Operating system version</li>
        <li>App version</li>
    </ul>

    <h2>2. How We Use Your Information</h2>
    <p>We use your information to:</p>
    <ul>
        <li>Manage your account and profile</li>
        <li>Track and manage points, redemptions, and shared points</li>
        <li>Process gift requests and approvals</li>
        <li>Send important notifications and updates</li>
        <li>Improve app performance and user experience</li>
    </ul>

    <h2>3. Notifications</h2>
    <p>
        JeelFlow Partner may send push notifications to inform you about points earned or redeemed and notify you about gift request status.
        You can control or disable notifications anytime from your device settings.
    </p>

    <h2>4. Point Sharing</h2>
    <p>Our app allows users to share points with other users. When using this feature:</p>
    <ul>
        <li>Basic user information (such as name or identifier) may be visible to complete the transaction</li>
        <li>Transaction details may be stored for record-keeping and reporting purposes</li>
    </ul>
    <p>
        We ensure that such data is only used for enabling the feature and maintaining transparency.
    </p>

    <h2>5. Data Sharing and Disclosure</h2>
    <p>We do <strong>not sell or rent</strong> your personal data.</p>
    <p>We may share information only:</p>
    <ul>
        <li>With trusted service providers (for backend services, notifications, etc.)</li>
        <li>When required by law or legal authorities</li>
        <li>To prevent fraud, misuse, or security issues</li>
    </ul>

    <h2>6. Data Security</h2>
    <p>
        We use appropriate security measures to protect your data. However, no system is completely secure,
        and we cannot guarantee absolute security.
    </p>

    <h2>7. Data Retention</h2>
    <p>
        We retain your data only as long as necessary for providing services, maintaining records, and complying with legal obligations.
    </p>

    <h2>8. Your Rights</h2>
    <p>You have the right to:</p>
    <ul>
        <li>Access your data</li>
        <li>Request correction or deletion</li>
    </ul>
    <p>You can contact us for any such requests.</p>

    <h2>9. Third-Party Services</h2>
    <p>
        Our app may use third-party services (such as Firebase for notifications or analytics tools)
        which may collect and process data according to their own privacy policies.
    </p>

    <h2>10. Changes to This Policy</h2>
    <p>
        We may update this Privacy Policy from time to time. Updates will be posted within the app or on this page.
    </p>

    <h2>11. Contact Us</h2>
    <p>If you have any questions regarding this Privacy Policy, please contact us:</p>
    <ul>
        <li><strong>Email:</strong> <a href="mailto:jeelflowpipe@gmail.com">jeelflowpipe@gmail.com</a></li>
    </ul>

    <p>
        By using JeelFlow Partner, you agree to this Privacy Policy.
    </p>

    <a href="index.php" class="pp-back">
        <i class="ri-arrow-left-line"></i> Back to Login
    </a>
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
