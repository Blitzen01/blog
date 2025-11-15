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
        <div class="mt-5"></div>
        <section class="py-5 bg-light" style="border-bottom-left-radius: 5rem; border-bottom-right-radius: 5rem;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="row align-items-center mb-5 pb-3">
                            <div class="col-md-8">
                                <h1 class="display-5 fw-bold text-dark mb-3">
                                    Welcome! I'm <span class="text-primary">IT Guy Who Chases Filipino Flavors.</span>
                                </h1>
                                <p class="lead text-muted mb-4">
                                    Your guide to leveling up your tech career and living a passion-filled life.
                                </p>

                                <h3 class="h5 fw-bold mb-2">Who Am I? Game, Food, Travel.</h3>
                                <p class="text-secondary">
                                    I'm <b>Ron Justin De Guzman</b>, an IT Graduate and current IT Staff, who is constantly coding, troubleshooting, and (most importantly) hunting down the best Filipino food.
                                </p>
                            </div>
                            
                            <div class="col-md-4 text-center mt-4 mt-md-0">
                                <img class="rounded-circle shadow-lg" 
                                    src="../assets/image/photo.png" 
                                    alt="Ron Justin De Guzman Profile Photo" 
                                    style="width: 100%; max-width: 200px; aspect-ratio: 1/1; object-fit: cover;">
                            </div>
                        </div>

                        <div class="p-4 bg-white rounded shadow-sm border-start border-5 border-primary mb-5">
                            <p class="mb-0">
                                My <strong class="text-primary">MISSION</strong> is simple: 
                                <b>show you how to navigate the IT world successfully</b>—from job hunting to skill development—while 
                                also <b>embracing a life full of flavor and adventure.</b> Whether you're here for career hacks, gaming deep-dives, or the ultimate adobo recipe,
                                I've got you covered. <strong class="text-dark">Let's level up together!</strong>
                            </p>
                        </div>

                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="card h-100 p-4 text-center border-0 shadow-hover-lg">
                                    <div class="card-body">
                                        <span class="text-info mb-3 d-inline-block" style="font-size: 3.5rem;">
                                            <i class="fa-solid fa-layer-group"></i>
                                        </span>
                                        <h4 class="card-title fw-bold">Level Up Your Skill</h4>
                                        <p class="card-text text-secondary mb-4">Master coding, troubleshooting, and advanced IT concepts.</p>
                                        <a href="#" class="btn btn-info text-white fw-bold w-100">Go to Code IT Blog</a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-sm-6">
                                <div class="card h-100 p-4 text-center border-0 shadow-hover-lg">
                                    <div class="card-body">
                                        <span class="text-info mb-3 d-inline-block" style="font-size: 3.5rem;">
                                            <i class="fa-solid fa-utensils"></i> </span>
                                        <h4 class="card-title fw-bold">Food & Adventure</h4>
                                        <p class="card-text text-secondary mb-4">Filipino food lifestyle, fun motorcycle trips, and more!</p>
                                        <a href="#" class="btn btn-info text-white fw-bold w-100">Lifestyle Blog</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mt-5 mt-lg-0">
                        <div class="bg-white p-4 rounded shadow-sm sticky-top" style="top: 20px;">
                            <div class="card shadow-sm mb-4">
                                <div class="card-body text-center">
                                    <h5 class="card-title fw-bold text-primary">Level Up Your Skills & Inbox</h5>
                                    <p class="card-text small text-muted">Get my Free PHP Cheat Sheet and weekly IT Career insights.</p>
                                    <form action="/subscribe-handler.php" method="POST">
                                        <div class="mb-3">
                                            <input type="email" class="form-control" placeholder="Your best email address" required>
                                        </div>
                                        <button type="submit" class="btn btn-info text-light w-100 fw-bold">Send Me the Cheat Sheet!</button>
                                    </form>
                                </div>
                            </div>

                            <h5 class="fw-bold mb-3 border-bottom pb-2 text-primary">🔥 Popular Posts</h5>
                            
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <a href="#" class="text-decoration-none text-dark d-block">
                                        <small class="text-info">Tech</small><br>
                                        <b>Top 5 Must-Have Skills for Junior Developers in 2026</b>
                                    </a>
                                </li>
                                <li class="mb-3">
                                    <a href="#" class="text-decoration-none text-dark d-block">
                                        <small class="text-info">Food</small><br>
                                        <b>The Ultimate Secret to the Best Adobo Recipe</b>
                                    </a>
                                </li>
                                <li class="mb-3">
                                    <a href="#" class="text-decoration-none text-dark d-block">
                                        <small class="text-info">Travel</small><br>
                                        <b>Chasing Waterfalls: A Weekend Ride to Tanay</b>
                                    </a>
                                </li>
                            </ul>
                            
                            <hr class="my-4">
                            <p class="small text-muted text-center">Stay updated with my latest adventures!</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5" id="start-here">
            <div class="container">
                <h3 class="mb-4"><b>Featured Articles</b></h3>
                
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                    
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <img src="../assets/image/bootstrap-card-sample.png" class="card-img-top" alt="Bootstrap Card Tutorial">
                            <div class="card-body">
                                <small class="text-muted">Code & IT</small>
                                <h5 class="card-title mt-1">The Bootstrap 5 Component You Need to Master First (The Card)</h5>
                                <a href="/post/bootstrap-card-tutorial" class="stretched-link"></a>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <img src="../assets/image/7coding-skill.png" class="card-img-top" alt="IT Staff Skills">
                            <div class="card-body">
                                <small class="text-muted">IT Career</small>
                                <h5 class="card-title mt-1">7 Non-Coding Skills That Saved My First Year as an IT Staff</h5>
                                <a href="/post/non-coding-skills" class="stretched-link"></a>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <img src="../assets/image/street-food.png" class="card-img-top" alt="Pinoy Street Food">
                            <div class="card-body">
                                <small class="text-muted">Lifestyle & Hobbies</small>
                                <h5 class="card-title mt-1">My Ultimate Pinoy Street Food Tier List</h5>
                                <a href="/post/pinoy-street-food" class="stretched-link"></a>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <img src="../assets/image/lol-tt.png" class="card-img-top" alt="Gaming Setup">
                            <div class="card-body">
                                <small class="text-muted">Gaming & Wellness</small>
                                <h5 class="card-title mt-1">How an Hour of LoL or Table Tennis Resets My Brain</h5>
                                <a href="/post/lol-table-tennis-reset" class="stretched-link"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
                
        <section class="py-5 bg-light">
            <div class="container">
                <h3 class="mb-4 text-center fw-bold text-dark">What Readers Say</h3>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <blockquote class="blockquote p-4 border-start border-5 border-primary bg-white shadow-sm rounded">
                            <p class="mb-0 fst-italic">"Ron's IT staff hacks saved me so much time this month! And his Samgyupsal review was 100% accurate—great advice whether it's code or food!"</p>
                            <footer class="blockquote-footer mt-2">
                                Mark P. <cite title="Source Title">— Subscriber & IT Enthusiast</cite>
                            </footer>
                        </blockquote>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5">
            <div class="container">
                <h3 class="mb-5 text-center fw-bold text-dark">Ready to Dive Deeper?</h3>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-5 text-center rounded shadow-sm border border-2 border-primary">
                            <i class="fa-solid fa-laptop-code text-primary mb-3" style="font-size: 3rem;"></i>
                            <h4 class="fw-bold">Master Your Dev Skills</h4>
                            <p class="text-secondary">Explore advanced PHP, Bootstrap 5 tutorials, career advice, and IT troubleshooting guides written by a staff engineer.</p>
                            <a href="/code-it" class="btn btn-primary btn-lg mt-3">Go to Code & IT Blog</a>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-5 text-center rounded shadow-sm border border-2 border-info">
                            <i class="fa-solid fa-motorcycle text-info mb-3" style="font-size: 3rem;"></i>
                            <h4 class="fw-bold">Fuel Your Life & Hobbies</h4>
                            <p class="text-secondary">Join the adventure! Read my honest street food reviews, check out my motorcycle trips, and follow my gaming adventures.</p>
                            <a href="/lifestyle" class="btn btn-info btn-lg text-white mt-3">Go to Lifestyle Blog</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5 bg-primary text-light">
            <div class="container text-center">
                <h2 class="fw-bold display-6">Don't Miss My Best Hacks!</h2>
                <p class="lead mb-4">
                    Get the **FREE IT Career Checklist** delivered straight to your inbox every Friday.
                </p>
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <form class="d-flex">
                            <input type="email" class="form-control form-control-lg me-2" placeholder="Enter your best email address" required>
                            <button type="submit" class="btn btn-warning btn-lg fw-bold">Sign Up Now</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        
        <?php include "../nav/user_footer.php"; ?>
        <script src="../assets/script/user_footer_script.js"></script>
    </body>
</html>