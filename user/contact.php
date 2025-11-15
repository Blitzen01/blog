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

        <section class="py-5 bg-light">
            <div class="container">
                <h1 class="display-5 fw-bold text-dark mb-3 text-center">
                    Connect with Ron Justin
                </h1>
                <p class="lead text-muted mb-5 text-center">
                    Find me on the platform that best suits your needs: from professional networking to casual food adventures.
                </p>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

                    <div class="col">
                        <div class="card h-100 p-3 shadow-sm border-0 border-start border-5 border-primary">
                            <div class="card-body d-flex align-items-center">
                                <i class="fa-brands fa-facebook-f text-primary me-4" style="font-size: 2.5rem;"></i>
                                <div>
                                    <h5 class="card-title fw-bold mb-0">Facebook</h5>
                                    <p class="card-text small text-muted">Updates, food posts, and general announcements.</p>
                                    <a href="https://www.facebook.com/ronjustin.work" target="_blank" class="text-decoration-none fw-bold">Connect Now &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 p-3 shadow-sm border-0 border-start border-5 border-info">
                            <div class="card-body d-flex align-items-center">
                                <i class="fa-brands fa-instagram text-info me-4" style="font-size: 2.5rem;"></i>
                                <div>
                                    <h5 class="card-title fw-bold mb-0">Instagram</h5>
                                    <p class="card-text small text-muted">Photos of PH food, rides, and personal life.</p>
                                    <a href="https://www.instagram.com/rjdg_022/" target="_blank" class="text-decoration-none fw-bold">See Photos &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 p-3 shadow-sm border-0 border-start border-5 border-dark">
                            <div class="card-body d-flex align-items-center">
                                <i class="fa-brands fa-discord text-dark me-4" style="font-size: 2.5rem;"></i>
                                <div>
                                    <h5 class="card-title fw-bold mb-0">Discord</h5>
                                    <p class="card-text small text-muted">Direct messaging and quick tech/gaming chat.</p>
                                    <span class="text-success small fw-bold">Username: blitzen#0122 (Manual Add)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 p-3 shadow-sm border-0 border-start border-5 border-primary">
                            <div class="card-body d-flex align-items-center">
                                <i class="fa-solid fa-envelope text-primary me-4" style="font-size: 2.5rem;"></i>
                                <div>
                                    <h5 class="card-title fw-bold mb-0">Email (Gmail)</h5>
                                    <p class="card-text small text-muted">Formal inquiries & collaborations only.</p>
                                    <span class="text-danger small fw-bold">Click button on Contact Form to send &rarr;</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 p-3 shadow-sm border-0 border-start border-5 border-success">
                            <div class="card-body d-flex align-items-center">
                                <i class="fa-brands fa-whatsapp text-success me-4" style="font-size: 2.5rem;"></i>
                                <div>
                                    <h5 class="card-title fw-bold mb-0">WhatsApp</h5>
                                    <p class="card-text small text-muted">Fast, direct chat for quick questions.</p>
                                    <a href="https://wa.me/639219879017" target="_blank" class="text-decoration-none fw-bold">Chat Now &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 p-3 shadow-sm border-0 border-start border-5 border-info">
                            <div class="card-body d-flex align-items-center">
                                <i class="fa-brands fa-viber text-info me-4" style="font-size: 2.5rem;"></i>
                                <div>
                                    <h5 class="card-title fw-bold mb-0">Viber</h5>
                                    <p class="card-text small text-muted">Another option for direct messaging.</p>
                                    <a href="viber://chat?number=%2B639219879017" target="_blank" class="text-decoration-none fw-bold">Chat Now &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> <div class="alert alert-secondary mt-5 text-center">
                    <h4 class="fw-bold">Security Note:</h4>
                    <p class="mb-0">Please use the provided links and instructions. Direct phone numbers and email addresses are withheld from this public list to prevent spam and trolling.</p>
                </div>

            </div>
        </section>
        
        <?php include "../nav/user_footer.php"; ?>
        <script src="../assets/script/user_footer_script.js"></script>
    </body>
</html>