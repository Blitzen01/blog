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
                <h1 class="display-4 fw-bold text-dark mb-4 text-center">Disclaimer & Terms</h1>
                <p class="lead text-muted mb-5 text-center">
                    Important Information Regarding Use of This Blog
                </p>

                <h3 class="fw-bold text-info mt-5 mb-3">1. Technical & Professional Advice</h3>
                <p>
                    All content on this blog—including coding tutorials, IT career advice, and troubleshooting steps—is based on the personal experience and opinion of Ron Justin De Guzman.
                </p>
                <div class="alert alert-danger bg-light-danger border-0 border-start border-5 border-danger shadow-sm">
                    <h5 class="fw-bold text-danger">⚠️ No Professional Guarantee:</h5>
                    <p class="mb-0 small">
                        The content is for **informational purposes only**. It does not constitute professional IT advice. You are responsible for testing and implementing any code or career strategy derived from this blog. We are not liable for any issues, loss of data, or professional damages resulting from following our advice.
                    </p>
                </div>

                <h3 class="fw-bold text-info mt-5 mb-3">2. Reviews and Affiliations</h3>
                <p>
                    We may review software tools, food establishments, or motorcycle gear.
                </p>
                <ul class="list-unstyled mb-4 ps-3">
                    <li class="mb-2"><i class="fa-solid fa-star text-primary me-2"></i> **Personal Opinion:** All reviews are our honest, personal opinion. Your experience may vary.</li>
                    <li class="mb-2"><i class="fa-solid fa-link text-primary me-2"></i> **Affiliate Disclosure:** This blog may contain affiliate links. If you click on a link and make a purchase, we may receive a small commission at no extra cost to you. We only link to products we genuinely recommend.</li>
                </ul>

                <h3 class="fw-bold text-info mt-5 mb-3">3. Intellectual Property</h3>
                <p>
                    All text, images, and code snippets are the property of Ron Justin De Guzman unless otherwise noted. You may not reproduce content without prior written consent. You are welcome to share snippets of code for learning purposes, but please link back to the original article.
                </p>
                
                <p class="mt-5 pt-3 border-top border-secondary">
                    By using this website, you agree to these terms. If you have questions, please use the <a href="/contact" class="text-primary fw-bold">Contact Page</a>.
                </p>
            </div>
        </section>
        
        <?php include "../nav/user_footer.php"; ?>
        <script src="../assets/script/user_footer_script.js"></script>
    </body>
</html>