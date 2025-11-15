<?php
    // Define your personal placeholders here for easy updating
    $my_gmail = "your.email@gmail.com"; 
    $my_facebook = "https://www.facebook.com/ronjustin.work";
    $my_instagram = "https://www.instagram.com/rjdg_022/";
    $my_whatsapp = "https://wa.me/639219879017"; 
    $my_viber = "viber://chat?number=%2B639219879017";

    // Standard includes
    include "../assets/cdn/cdn_links.php"; 
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Developer Resources & Tools - Ron Justin</title>
        <link rel="stylesheet" href="../assets/style/main_style.css">
    </head>

    <body>
        <?php include "../nav/user_header.php"; ?>
        
        <div class="mt-5 pt-5"></div>

        <section class="py-5">
            <div class="container">
                <h1 class="display-4 fw-bold text-dark mb-3 text-center">
                    My Essential IT & Dev Toolkit ⚙️
                </h1>
                <p class="lead text-muted mb-5 text-center">
                    The highly useful software, courses, and tools I rely on daily as an IT Staff and developer.
                </p>

                <ul class="nav nav-pills justify-content-center mb-5 bg-light p-3 shadow-sm rounded">
                    <li class="nav-item"><a class="nav-link active text-light" href="#dev-tools">Code & Dev</a></li>
                    <li class="nav-item"><a class="nav-link" href="#design-ui">Design & UI</a></li>
                    <li class="nav-item"><a class="nav-link" href="#career-it">IT & Career</a></li>
                    <li class="nav-item"><a class="nav-link" href="#lifestyle-gear">Lifestyle & Gear</a></li>
                </ul>
                
                <div id="dev-tools" class="scroll-target pt-4">
                    <h2 class="fw-bold border-bottom pb-2 mb-4 text-primary">💻 Core Development & Workflow</h2>
                    <p class="text-secondary mb-4">These are the essential applications and frameworks I use for PHP, Bootstrap, and general web maintenance.</p>
                    
                    <div class="row g-4 mb-5">
                        <div class="col-md-6 col-lg-4"><div class="card h-100 shadow-hover border-start border-4 border-primary"><div class="card-body"><h5 class="card-title fw-bold">VS Code (Editor)</h5><p class="small text-muted mb-2">Editor</p><p class="card-text small">My indispensable code editor. Lightweight, highly customizable, and perfect for PHP/Bootstrap projects.</p><a href="https://code.visualstudio.com/" target="_blank" class="text-primary fw-bold text-decoration-none">Download VS Code &rarr;</a></div></div></div>
                        <div class="col-md-6 col-lg-4"><div class="card h-100 shadow-hover border-start border-4 border-info"><div class="card-body"><h5 class="card-title fw-bold">Bootstrap 5 (Framework)</h5><p class="small text-muted mb-2">Frontend</p><p class="card-text small">The fastest way to build modern, responsive frontends. I recommend mastering the Card and Grid system first.</p><a href="https://getbootstrap.com/docs/5.3/getting-started/introduction/" target="_blank" class="text-info fw-bold text-decoration-none">Visit Bootstrap Docs &rarr;</a></div></div></div>
                        <div class="col-md-6 col-lg-4"><div class="card h-100 shadow-hover border-start border-4 border-primary"><div class="card-body"><h5 class="card-title fw-bold">XAMPP (Local Server)</h5><p class="small text-muted mb-2">Local Dev Environment</p><p class="card-text small">Simple, reliable server setup for running Apache, PHP, and MySQL on a local machine.</p><a href="https://www.apachefriends.org/index.html" target="_blank" class="text-primary fw-bold text-decoration-none">Get XAMPP &rarr;</a></div></div></div>
                        <div class="col-md-6 col-lg-4"><div class="card h-100 shadow-hover border-start border-4 border-dark"><div class="card-body"><h5 class="card-title fw-bold">Git & GitHub</h5><p class="small text-muted mb-2">Version Control</p><p class="card-text small">Essential for collaboration and backing up code. Master branching and merging early in your career.</p><a href="https://github.com/" target="_blank" class="text-dark fw-bold text-decoration-none">Explore GitHub &rarr;</a></div></div></div>
                        <div class="col-md-6 col-lg-4"><div class="card h-100 shadow-hover border-start border-4 border-warning"><div class="card-body"><h5 class="card-title fw-bold">Postman</h5><p class="small text-muted mb-2">API Testing</p><p class="card-text small">My go-to tool for testing APIs, endpoints, and understanding request/response data structures.</p><a href="https://www.postman.com/" target="_blank" class="text-warning fw-bold text-decoration-none">Get Postman &rarr;</a></div></div></div>
                    </div>
                </div>

                <div id="design-ui" class="mt-5 pt-5 scroll-target">
                    <h2 class="fw-bold border-bottom pb-2 mb-4 text-primary">🎨 Design, UI/UX, & Assets</h2>
                    <p class="text-secondary mb-4">Tools I use to create clean user interfaces and find free, high-quality design assets.</p>
                    
                    <ul class="list-group list-group-flush mb-5 shadow-sm rounded">
                        <li class="list-group-item d-flex justify-content-between align-items-center"><div><h5 class="mb-1 fw-bold">Font Awesome</h5><small class="text-muted">The best library for icons (like the ones on this page!).</small></div><a href="https://fontawesome.com/" target="_blank" class="btn btn-sm btn-outline-info">Go to Site</a></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center"><div><h5 class="mb-1 fw-bold">Pexels/Unsplash</h5><small class="text-muted">Free stock photos for blog hero images and cards.</small></div><a href="https://www.pexels.com/" target="_blank" class="btn btn-sm btn-outline-info">Go to Site</a></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center"><div><h5 class="mb-1 fw-bold">Coolors</h5><small class="text-muted">A quick color palette generator for new projects.</small></div><a href="https://coolors.co/" target="_blank" class="btn btn-sm btn-outline-info">Go to Site</a></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center"><div><h5 class="mb-1 fw-bold">Figma</h5><small class="text-muted">The industry standard for quick mockups and design collaboration.</small></div><a href="https://www.figma.com/" target="_blank" class="btn btn-sm btn-outline-info">Go to Site</a></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center"><div><h5 class="mb-1 fw-bold">Google Fonts</h5><small class="text-muted">High-quality, free fonts that load fast on any website.</small></div><a href="https://fonts.google.com/" target="_blank" class="btn btn-sm btn-outline-info">Go to Site</a></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center"><div><h5 class="mb-1 fw-bold">Canva</h5><small class="text-muted">Great for creating quick featured images and social media graphics.</small></div><a href="https://www.canva.com/" target="_blank" class="btn btn-sm btn-outline-info">Go to Site</a></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center"><div><h5 class="mb-1 fw-bold">Flaticon</h5><small class="text-muted">Free icon packs for commercial use.</small></div><a href="https://www.flaticon.com/" target="_blank" class="btn btn-sm btn-outline-info">Go to Site</a></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center"><div><h5 class="mb-1 fw-bold">Dribbble</h5><small class="text-muted">Source for design inspiration and modern UI trends.</small></div><a href="https://dribbble.com/" target="_blank" class="btn btn-sm btn-outline-info">Go to Site</a></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center"><div><h5 class="mb-1 fw-bold">Adobe Color</h5><small class="text-muted">Advanced color wheel for complex palettes.</small></div><a href="https://color.adobe.com/create/color-wheel" target="_blank" class="btn btn-sm btn-outline-info">Go to Site</a></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center"><div><h5 class="mb-1 fw-bold">Remove.bg</h5><small class="text-muted">Quickly remove backgrounds from images for clean graphics.</small></div><a href="https://www.remove.bg/" target="_blank" class="btn btn-sm btn-outline-info">Go to Site</a></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center"><div><h5 class="mb-1 fw-bold">Material Icons</h5><small class="text-muted">Google's vast library of system icons.</small></div><a href="https://fonts.google.com/icons" target="_blank" class="btn btn-sm btn-outline-info">Go to Site</a></li>
                        <li class="list-group-item d-flex justify-content-between align-items-center"><div><h5 class="mb-1 fw-bold">LottieFiles</h5><small class="text-muted">Free animated JSON files for web interaction.</small></div><a href="https://lottiefiles.com/" target="_blank" class="btn btn-sm btn-outline-info">Go to Site</a></li>

                    </ul>
                </div>
                
                <div id="career-it" class="mt-5 pt-5 scroll-target">
                    <h2 class="fw-bold border-bottom pb-2 mb-4 text-primary">💼 IT Career & Troubleshooting</h2>
                    <p class="text-secondary mb-4">Must-have resources for networking, certifications, and everyday IT staff tasks.</p>

                    <div class="row g-4 mb-5">
                        <div class="col-lg-6">
                            <div class="p-4 rounded border border-2 border-warning shadow-sm h-100">
                                <h4 class="fw-bold text-warning"><i class="fa-solid fa-graduation-cap me-2"></i> Certifications</h4>
                                <ul class="list-unstyled mt-3 small">
                                    <li class="mb-1"><strong>CompTIA A+:</strong> Essential for foundational IT skills.</li>
                                    <li class="mb-1"><strong>CCNA:</strong> The networking standard for career growth.</li>
                                    <li class="mb-1"><strong>Azure/AWS Fundamentals:</strong> Cloud is critical for future roles.</li>
                                    <li class="mb-1"><strong>ITIL 4:</strong> Good for process and service management roles.</li>
                                    <li class="mb-1">**CompTIA Security+:** For essential cybersecurity foundations.</li>
                                    <li class="mb-1">**Microsoft 365 Certified:** For modern workplace administration.</li>
                                </ul>
                                <a href="https://www.comptia.org/" class="btn btn-sm btn-outline-warning mt-2">Find Study Guides</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="p-4 rounded border border-2 border-success shadow-sm h-100">
                                <h4 class="fw-bold text-success"><i class="fa-solid fa-clipboard-question me-2"></i> Troubleshooting Guides</h4>
                                <ul class="list-unstyled mt-3 small">
                                    <li class="mb-1"><strong>Network Checklist:</strong> The steps I follow for connectivity issues.</li>
                                    <li class="mb-1"><strong>Backup Automation:</strong> My favorite simple scripts for data redundancy.</li>
                                    <li class="mb-1"><strong>OS Deployment:</strong> Windows/Linux quick deployment guides.</li>
                                    <li class="mb-1">**Active Directory Basics:** Quick lookup for user management.</li>
                                    <li class="mb-1">**Remote Desktop Protocol (RDP) Fixes:** Common port and firewall checks.</li>
                                    <li class="mb-1">**PowerShell Scripting Basics:** Useful command references.</li>
                                </ul>
                                <a href="YOUR_INTERNAL_CHECKLIST_LINK" class="btn btn-sm btn-outline-success mt-2">See My Checklists</a>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 mt-4 bg-light rounded shadow-sm">
                        <h4 class="fw-bold text-primary mb-3"><i class="fa-solid fa-user-tie me-2"></i> Career & Interview Prep</h4>
                        <ul class="list-unstyled small row">
                            <li class="col-md-6 mb-2"><strong>Job Search:</strong> <a href="https://www.linkedin.com/jobs/" target="_blank">LinkedIn Jobs</a> (Professional)</li>
                            <li class="col-md-6 mb-2"><strong>Mock Interviews:</strong> <a href="https://interviewing.io/" target="_blank">Interviewing.io</a></li>
                            <li class="col-md-6 mb-2"><strong>Resume Template:</strong> My personal <a href="resume.php">Bootstrap 5 Resume Template</a> (Internal Link)</li>
                            <li class="col-md-6 mb-2"><strong>Salary Data:</strong> <a href="https://www.glassdoor.com/Salaries/index.htm" target="_blank">Glassdoor Salaries</a></li>
                        </ul>
                    </div>
                </div>

                <div id="lifestyle-gear" class="mt-5 pt-5 scroll-target">
                    <h2 class="fw-bold border-bottom pb-2 mb-4 text-primary">🏍️ Lifestyle & Gear Recommendations</h2>
                    <p class="text-secondary mb-4">My favorite gear and accessories for motorcycling, gaming, and Filipino food prep.</p>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-hover shadow-sm rounded">
                            <thead>
                                <tr class="bg-primary text-light">
                                    <th>Item</th>
                                    <th>Category</th>
                                    <th>Why I Use It</th>
                                    <th>Link</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td>**Shoei Neotec II**</td><td>Motorcycle Helmet</td><td>Premium comfort and safety for long rides.</td><td><a href="YOUR_AFFILIATE_HELMET_LINK" target="_blank" class="text-primary">View Product</a></td></tr>
                                <tr><td>**Logitech G Pro Mouse**</td><td>Gaming Gear</td><td>Lightweight and precise control for LoL sessions.</td><td><a href="YOUR_AFFILIATE_MOUSE_LINK" target="_blank" class="text-primary">View Product</a></td></tr>
                                <tr><td>**Ninja Foodi Grill**</td><td>Food Prep</td><td>Best for quick, smokeless indoor BBQ/Samgyupsal.</td><td><a href="YOUR_AFFILIATE_GRILL_LINK" target="_blank" class="text-primary">View Product</a></td></tr>
                                <tr><td>**HyperX Cloud II**</td><td>Gaming Headset</td><td>Comfortable and great directional sound for gaming.</td><td><a href="YOUR_AFFILIATE_HEADSET_LINK" target="_blank" class="text-primary">View Product</a></td></tr>
                                <tr><td>**GoPro Hero 11**</td><td>Motorcycle Camera</td><td>The best stabilization for high-quality riding vlogs.</td><td><a href="YOUR_AFFILIATE_GOPRO_LINK" target="_blank" class="text-primary">View Product</a></td></tr>
                                <tr><td>**Lalamove/Grab**</td><td>Delivery Service</td><td>Essential for getting food and gear across Metro Manila quickly.</td><td><a href="LALAMOVE_LINK" target="_blank" class="text-primary">Download App</a></td></tr>
                                <tr><td>**Nintendo Switch**</td><td>Console</td><td>Great for relaxing and casual gaming breaks (non-LoL).</td><td><a href="YOUR_AFFILIATE_SWITCH_LINK" target="_blank" class="text-primary">View Product</a></td></tr>
                                <tr><td>**Nikon Z50**</td><td>Camera Gear</td><td>My favorite mirrorless camera for travel and food photography.</td><td><a href="YOUR_AFFILIATE_CAMERA_LINK" target="_blank" class="text-primary">View Product</a></td></tr>

                            </tbody>
                        </table>
                    </div>
                </div>


                <div class="mt-5 pt-4 text-center">
                    <p class="lead fw-bold text-dark">Did I miss your favorite tool?</p>
                    <a href="/contact" class="btn btn-lg btn-primary shadow-lg">Suggest a Resource on the Contact Page!</a>
                </div>

            </div>
        </section>

        <?php include "../nav/user_footer.php"; ?>

        <script>
            // This script handles only smooth scrolling on click.
            // It compensates for your fixed header height (assuming around 70px)
            $(document).ready(function(){
                // Target all links with a hash (#) that are NOT the top navigation links
                $('a[href^="#"]').on('click', function(event) {
                    if (this.hash !== "") {
                        event.preventDefault(); // Prevent default anchor jump

                        var hash = this.hash;
                        
                        // Use a fixed offset of 100px to account for your fixed header.
                        // This ensures the section title lands below the header.
                        var fixedOffset = 100;

                        $('html, body').animate({
                            scrollTop: $(hash).offset().top - fixedOffset
                        }, 800, function(){
                             // Optional: Update URL hash after scroll completes
                             window.location.hash = hash; 
                        });
                    }
                });
            });
        </script>
    </body>
</html>