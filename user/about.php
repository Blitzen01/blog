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
                
                <div class="row align-items-center mb-5 pb-3">
                    <div class="col-lg-8">
                        <h1 class="display-4 fw-bold text-dark mb-3">
                            Hi, I'm <span class="text-primary">Ron Justin De Guzman</span>
                        </h1>
                        <p class="lead text-muted mb-4">
                            I'm the <b>IT Staff</b> who codes, troubleshoots networks, and spends his weekends chasing the best Filipino Street Food and leveling up in LoL.
                        </p>

                        <p class="text-secondary">
                            Welcome to my corner of the web! I started this blog to bridge my professional life in IT with my passions for food, gaming, and motorcycling. Whether you need a Bootstrap hack or a Samgyupsal recommendation, you're in the right place.
                        </p>
                        
                        <a href="contact.php" class="btn btn-primary btn-lg mt-3 shadow-sm">Get in Touch / Collaborate</a>
                    </div>
                    
                    <div class="col-lg-4 text-center mt-5 mt-lg-0">
                        <img class="rounded-circle shadow-lg" 
                            src="../assets/image/photo.png" 
                            alt="Ron Justin De Guzman Profile Photo" 
                            style="width: 100%; max-width: 300px; aspect-ratio: 1/1; object-fit: cover; border: 5px solid var(--violet-blue);">
                    </div>
                </div>

                <hr class="my-5">

                <div class="row mb-5">
                    <div class="col-md-6 mb-4">
                        <h3 class="fw-bold text-primary mb-3">My Professional Stack</h3>
                        <p class="text-secondary">
                            As an IT graduate and current IT Staff, my work involves solving real-world technical problems daily. Here are the tools and skills I focus on:
                        </p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fa-solid fa-code text-info me-2"></i> <b>Backend:</b> PHP, Database Management</li>
                            <li class="mb-2"><i class="fa-solid fa-mobile-screen text-info me-2"></i> <b>Frontend:</b> HTML, CSS, JavaScript</li>
                            <li class="mb-2"><i class="fa-solid fa-cubes text-info me-2"></i> <b>Frameworks:</b> Bootstrap 5 (my go-to for speed)</li>
                            <li class="mb-2"><i class="fa-solid fa-gear text-info me-2"></i> <b>Career:</b> Troubleshooting, Networking, IT Support/Staff Best Practices</li>
                        </ul>
                        <a href="/code-it" class="btn btn-info text-light mt-3">See All Coding Tutorials <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>

                    <div class="col-md-6 mb-4">
                        <h3 class="fw-bold text-info mb-3">My Life Outside the Network</h3>
                        <p class="text-secondary">
                            When I'm not in the office or debugging code, you can find me here:
                        </p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fa-solid fa-utensils text-primary me-2"></i> <b>PH Foodie:</b> Hunting the best Street Food, Samgyupsal, and Unli Wings spots.</li>
                            <li class="mb-2"><i class="fa-solid fa-motorcycle text-primary me-2"></i> <b>Motorcycling:</b> Exploring new routes and sharing gear reviews.</li>
                            <li class="mb-2"><i class="fa-solid fa-gamepad text-primary me-2"></i> <b>Gaming:</b> Relaxing with League of Legends and building in Roblox.</li>
                            <li class="mb-2"><i class="fa-solid fa-table-tennis-paddle-ball text-primary me-2"></i> <b>Sports:</b> Trying to master the backhand in Table Tennis.</li>
                        </ul>
                        <a href="/lifestyle" class="btn btn-info text-light mt-3">Explore Food & Rides <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>
                </div>
                
                <hr class="my-5">
                
                <div class="p-4 bg-light rounded shadow-sm border-start border-5 border-info">
                    <h4 class="fw-bold text-dark">My Mission for You:</h4>
                    <p class="mb-0 text-secondary">
                        To provide <b>actionable tech knowledge</b> from a real-world IT perspective, combined with <b>relatable, fun content</b> that celebrates the best of Filipino life and hobbies. Let's make learning effective and life enjoyable!
                    </p>
                </div>

            </div>
        </section>
        
        <?php include "../nav/user_footer.php"; ?>
        <script src="../assets/script/user_footer_script.js"></script>
    </body>
</html>