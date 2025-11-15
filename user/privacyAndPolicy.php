<?php
    include "../assets/cdn/cdn_links.php";
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Personal Blog</title>

        <link rel="stylesheet" href="../assets/style/main_style.css">
        <link rel="stylesheet" href="../assets/style/user_footer_style.css">
    </head>

    <body>
        <?php include "../nav/user_header.php"; ?>
        
        <!-- puting white space to make the display not sticking at the nav bar -->
        <div class="mt-5"></div>

        <section class="py-5">
            <div class="container">
                <h1 class="display-4 fw-bold text-dark mb-4 text-center">Privacy Policy</h1>
                <p class="lead text-muted mb-5 text-center">
                    Effective Date: November 15, 2025
                </p>

                <h3 class="fw-bold text-primary mt-5 mb-3">1. Information We Collect</h3>
                <p>
                    We collect information primarily to improve our website and provide you with relevant content.
                </p>
                <ul class="list-unstyled mb-4 ps-3">
                    <li class="mb-2"><i class="fa-solid fa-circle-dot text-info me-2"></i> **Personal Data:** When you sign up for our email list or contact us via the form, we collect your **Name** and **Email Address**.</li>
                    <li class="mb-2"><i class="fa-solid fa-circle-dot text-info me-2"></i> **Non-Personal Data (Cookies/Analytics):** We use tools like **Google Analytics** and browser cookies to track general visitor activity (pages visited, time on site, referring website). This data is anonymized and helps us see which tutorials or food reviews are most popular.</li>
                </ul>

                <h3 class="fw-bold text-primary mt-5 mb-3">2. How Your Information is Used</h3>
                <p>Your data is used solely for the following purposes:</p>
                <ul class="list-unstyled mb-4 ps-3">
                    <li class="mb-2"><i class="fa-solid fa-envelope-open-text text-info me-2"></i> To **send you email newsletters** (if you subscribe) with new blog posts and updates.</li>
                    <li class="mb-2"><i class="fa-solid fa-chart-line text-info me-2"></i> To **analyze website traffic** and user behavior to improve site performance and content relevance.</li>
                    <li class="mb-2"><i class="fa-solid fa-reply text-info me-2"></i> To **respond directly** to your contact form submissions or direct emails.</li>
                </ul>

                <h3 class="fw-bold text-primary mt-5 mb-3">3. Your Choices and Rights</h3>
                <p>
                    You are always in control of your data:
                </p>
                <ul class="list-unstyled mb-4 ps-3">
                    <li class="mb-2"><i class="fa-solid fa-arrow-right-from-bracket text-info me-2"></i> **Unsubscribe:** You can unsubscribe from our email list at any time using the link provided in every email.</li>
                    <li class="mb-2"><i class="fa-solid fa-cookie-bite text-info me-2"></i> **Cookies:** You can instruct your browser to refuse all cookies or to indicate when a cookie is being sent.</li>
                </ul>
                
                <p class="mt-5 pt-3 border-top border-secondary">
                    If you have questions about this Privacy Policy, please contact us via our <a href="/contact" class="text-primary fw-bold">Contact Page</a>.
                </p>

            </div>
        </section>
        
        <?php include "../nav/user_footer.php"; ?>
        <script src="../assets/script/user_footer_script.js"></script>
    </body>
</html>