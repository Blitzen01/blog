<?php
    // Standard includes
    include "../assets/cdn/cdn_links.php"; 
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Reviews & Hobbies - Ron Justin</title>
        <link rel="stylesheet" href="../assets/style/main_style.css">
        <style>
            .section-header-icon {
                color: var(--bs-primary); /* Primary color for all main section icons */
            }
            .card-img-top-placeholder {
                height: 200px; /* Standard height for all placeholder images */
                object-fit: cover;
                background-color: #f8f9fa; /* Light background for placeholders */
                display: flex;
                align-items: center;
                justify-content: center;
                color: #6c757d; /* Muted color for text */
                font-size: 1.1rem;
                border-bottom: 1px solid #dee2e6;
            }
        </style>
    </head>

    <body>
        <?php include "../nav/user_header.php"; ?>
        
        <div class="mt-5 pt-5"></div>

        <section class="py-5">
            <div class="container">
                <h1 class="display-4 fw-bold text-dark mb-3 text-center">
                    My Personal Reviews & Experiences 📝
                </h1>
                <p class="lead text-muted mb-5 text-center">
                    Detailed insights on food, gear, strategy, and tips from my life outside of IT and development.
                </p>

                <ul class="nav nav-pills justify-content-center mb-5 bg-light p-3 shadow-sm rounded">
                    <li class="nav-item"><a class="nav-link active text-light" href="#food-reviews">Food Reviews</a></li>
                    <li class="nav-item"><a class="nav-link" href="#motorcycle-tips">Motorcycle Tips</a></li>
                    <li class="nav-item"><a class="nav-link" href="#gaming">Gaming Strategy</a></li>
                    <li class="nav-item"><a class="nav-link" href="#table-tennis">Table Tennis Tips</a></li>
                </ul>

                ---

                <div id="food-reviews" class="pt-4 mb-5">
                    <h2 class="fw-bold border-bottom pb-2 mb-4 text-dark"><i class="fas fa-utensils me-3 section-header-icon"></i> Filipino Food Reviews & Favorites</h2>
                    <p class="text-secondary mb-4">My honest takes on street food finds and the best spots for unlimited Samgyupsal around Cavite and Manila.</p>

                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-hover">
                                <img src="../assets/image/isaw.png" class="card-img-top" alt="Isaw street food">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">Street Food Review: My Perfect Isaw Spot</h5>
                                    <p class="card-text small text-muted">The secret to great **Isaw** is the marinade and the grill time. I found a stall near Kawit where they use a simple, slightly sweet marinade and grill it quickly over high heat, ensuring it's crispy outside and tender inside. The vinegar dip must have chilies and onions—non-negotiable!</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-hover">
                                <img src="../assets/image/valuevsquality.png" class="card-img-top" alt="Samgyupsal spread">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">Samgyupsal: Value vs. Quality Comparison</h5>
                                    <p class="card-text small text-muted">I've tried numerous **Unlimited Samgyup** spots. My advice: **don't settle for the cheapest option.** Pay the extra P100-200 for places that offer premium cuts of beef/pork and better side dishes. The quality of the meat and the speed of service drastically affect the experience.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-hover">
                                <img src="../assets/image/foodinside.png" class="card-img-top" alt="Ninja Foodi Grill">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">Home Cooking: Why I love the Ninja Foodi Grill</h5>
                                    <p class="card-text small text-muted">When I want quick grilled pork belly (Liempo) without setting off the smoke detector, the **Ninja Foodi Grill** is my tool. It’s fantastic for smokeless indoor BBQ, making dinner simple even on busy weeknights. Highly recommend for condo dwellers.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                ---

                <div id="motorcycle-tips" class="pt-4 mb-5">
                    <h2 class="fw-bold border-bottom pb-2 mb-4 text-dark"><i class="fas fa-motorcycle me-3 section-header-icon"></i> Motorcycle Rides & Essential Riding Tips</h2>
                    <p class="text-secondary mb-4">Sharing the best routes in Luzon and the safety gear/maintenance tips I learned the hard way.</p>
                    
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-hover">
                                <img src="../assets/image/" class="card-img-top" alt="Motorcycle tire pressure gauge">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">Riding Tip: The Importance of Weekly Tire Checks</h5>
                                    <p class="card-text small text-muted">I was surprised how much better my bike handled when I started checking my tire pressure every weekend. **Proper pressure** improves handling, reduces braking distance in an emergency, and saves you money on fuel. Get a reliable digital gauge—it's worth the investment.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-hover">
                                <img src="../assets/image/" class="card-img-top" alt="Scenic road in Tanay, Rizal">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">Favorite Route Review: Tanay, Rizal</h5>
                                    <p class="card-text small text-muted">The scenic route to **Tanay, Rizal**, is my favorite escape. The roads are challenging enough to be engaging but generally well-maintained. The **best time to ride** is early morning on a weekday to avoid the traffic and catch the cool mountain air. Always fill up before you leave Manila.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-hover">
                                <img src="../assets/image/" class="card-img-top" alt="Shoei Neotec II helmet">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">Gear Review: Why I Use the Shoei Neotec II</h5>
                                    <p class="card-text small text-muted">I invest in premium modular helmets because safety is non-negotiable. The **Shoei Neotec II** is quiet, comfortable for long trips, and the modular design is incredibly convenient for quick stops. Never compromise on helmet quality; your head deserves the best protection.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                ---

                <div id="gaming" class="pt-4 mb-5">
                    <h2 class="fw-bold border-bottom pb-2 mb-4 text-dark"><i class="fas fa-gamepad me-3 section-header-icon"></i> Gaming Strategy & Fun (LoL & Roblox)</h2>
                    <p class="text-secondary mb-4">Tips for climbing the LoL ladder and my favorite casual escapes on Roblox.</p>
                    
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-hover">
                                <img src="../assets/image/" class="card-img-top" alt="League of Legends jungle camp">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">LoL Strategy: Top 3 Jungler Picks for Solo Queue</h5>
                                    <p class="card-text small text-muted">If you want to climb, forget flashy mechanics. Focus on junglers with **simple, reliable ganks and good clear speed**. I rely on champions like Warwick or Vi for consistent impact, which is far more important than playing complex champions perfectly.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-hover">
                                <img src="../assets/image/" class="card-img-top" alt="Creative Roblox world screenshot">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">Roblox: My Favorite Creative Worlds</h5>
                                    <p class="card-text small text-muted">When I need a break from competitive games, **Roblox** is a great escape. I prefer unique building games or role-playing worlds over the top-ten list. I find the small, community-focused experiences are usually the most creative and least stressful.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-hover">
                                <img src="../assets/image/" class="card-img-top" alt="Logitech G Pro gaming mouse">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">Gear Review: Why I Use the Logitech G Pro Mouse</h5>
                                    <p class="card-text small text-muted">For competitive gaming, the mouse is everything. The **Logitech G Pro** is lightweight and has reliable sensors. This lack of bulk allows for quicker, more precise movements during crucial moments in LoL matches—it genuinely improved my cursor accuracy.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                ---

                <div id="table-tennis" class="pt-4 mb-5">
                    <h2 class="fw-bold border-bottom pb-2 mb-4 text-dark"><i class="fas fa-table-tennis me-3 section-header-icon"></i> Table Tennis Tips: My Training Routine</h2>
                    <p class="text-secondary mb-4">How I train, the gear I use, and the most common mistakes I see beginners make.</p>
                    
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-hover">
                                <img src="../assets/image/" class="card-img-top" alt="Table tennis player serving">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">Drill Focus: Mastering the Push and Flick Serve</h5>
                                    <p class="card-text small text-muted">The key to table tennis success is controlling the first point. I constantly drill the **low push** (to force a defensive return) and the **quick flick** (for a surprise attack). Focus on consistency and wrist snap over brute power.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-hover">
                                <img src="../assets/image/" class="card-img-top" alt="Table tennis racket">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">Gear Advice: Rubber Matters More Than the Blade</h5>
                                    <p class="card-text small text-muted">Beginners spend too much on expensive blades. Your **rubber choice (the sheet)** determines your speed and spin. I recommend starting with a balanced rubber and only upgrading the blade once your technique is solid.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-4 text-center">
                    <p class="lead fw-bold text-dark">Have a suggestion for my next review or a technical question?</p>
                    <a href="/contact.php" class="btn btn-lg btn-primary shadow-lg">Contact Me Directly</a>
                </div>

            </div>
        </section>

        <?php include "../nav/user_footer.php"; ?>

        <script>
            // JavaScript for smooth anchor scrolling
            $('a[href^="#"]').on('click', function(event) {
                if (this.hash !== "") {
                    event.preventDefault(); 
                    var hash = this.hash;
                    var fixedOffset = 100; // Offset for fixed header
                    $('html, body').animate({
                        scrollTop: $(hash).offset().top - fixedOffset
                    }, 800);
                }
            });
        </script>
    </body>
</html>