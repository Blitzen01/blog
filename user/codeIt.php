<?php
    // Standard includes
    include "../assets/cdn/cdn_links.php"; 
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dev & IT Tutorials - Ron Justin</title>
        <link rel="stylesheet" href="../assets/style/main_style.css">
    </head>

    <body>
        <?php include "../nav/user_header.php"; ?>
        
        <div class="mt-5 pt-5"></div>

        <section class="py-5">
            <div class="container">
                <h1 class="display-4 fw-bold text-dark mb-3 text-center">
                    Dev & IT Learning Guides from My Desk 🧠
                </h1>
                <p class="lead text-muted mb-5 text-center">
                    These are the resources that actually helped me as an IT Staff and developer. Learn from my practical experience!
                </p>

                <div id="coding-tutorials" class="pt-4">
                    <h2 class="fw-bold border-bottom pb-2 mb-4 text-primary"><i class="fas fa-file-code me-3"></i> PHP & JavaScript: My Learning Path</h2>
                    <p class="text-secondary mb-4">Focus on these fundamentals. They make up the core logic for almost any web application I build.</p>

                    <div class="row g-4 mb-5">
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-start border-4 border-success">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">Start with PHP Form Handling</h5>
                                    <p class="card-text small text-muted">I recommend starting here to grasp how data is submitted, validated, and how to connect to MySQL. **Master form sanitation first—it prevents major security issues.**</p>
                                    <a href="https://www.w3schools.com/php/" target="_blank" class="text-success fw-bold text-decoration-none">W3Schools PHP Guide &rarr;</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-start border-4 border-success">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">Level-Up to Modern PHP (OOP)</h5>
                                    <p class="card-text small text-muted">When you're ready for bigger projects (like an inventory system), frameworks are necessary. Laracasts teaches the **Object-Oriented Programming (OOP)** needed to use tools like Laravel effectively.</p>
                                    <a href="https://www.laracasts.com/" target="_blank" class="text-success fw-bold text-decoration-none">Laracasts (Modern PHP) &rarr;</a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-start border-4 border-warning">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">JavaScript: Don't Skip the MDN Docs</h5>
                                    <p class="card-text small text-muted">Forget quick fixes! When JS is truly broken, the **MDN Docs** are the only reliable source for core behavior. Understanding **asynchronous programming (async/await)** is absolutely crucial.</p>
                                    <a href="https://developer.mozilla.org/en-US/docs/Web/JavaScript" target="_blank" class="text-warning fw-bold text-decoration-none">MDN JavaScript Guide &rarr;</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-start border-4 border-warning">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">Practice by Building Small Apps</h5>
                                    <p class="card-text small text-muted">Theory is useless without practice. Use **FreeCodeCamp** to build small apps and solidify everything you learn about functions and direct DOM manipulation. **This is what shows up on my portfolio.**</p>
                                    <a href="https://www.freecodecamp.org/" target="_blank" class="text-warning fw-bold text-decoration-none">FreeCodeCamp &rarr;</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-start border-4 border-success">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">The Importance of PHP Security</h5>
                                    <p class="card-text small text-muted">I learned the hard way: always use **prepared statements** for database queries. This single technique protects against SQL Injection, which is often the first thing malicious users try.</p>
                                    <a href="https://www.php.net/manual/en/security.database.sql-injection.php" target="_blank" class="text-success fw-bold text-decoration-none">PHP Security Manual &rarr;</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-start border-4 border-warning">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">APIs: Testing with Postman</h5>
                                    <p class="card-text small text-muted">When dealing with external services (APIs), use **Postman**. It lets you quickly test HTTP requests (GET, POST, etc.) and see the raw data before you waste time coding the front-end logic.</p>
                                    <a href="https://www.postman.com/" target="_blank" class="text-warning fw-bold text-decoration-none">Download Postman &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>

                <div id="bootstrap-guides" class="mt-5 pt-5">
                    <h2 class="fw-bold border-bottom pb-2 mb-4 text-primary"><i class="fab fa-bootstrap me-3"></i> Bootstrap 5 Guides: My Speed Secret</h2>
                    <p class="text-secondary mb-4">Bootstrap is my main tool for creating a clean UI fast. Spend time mastering the Grid System and Utility classes!</p>

                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <div class="card h-100 shadow-sm border-start border-4 border-info">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">Utility Classes > Custom CSS</h5>
                                    <p class="card-text small text-muted">If you can add spacing, colors, or borders using classes like `mt-3`, `bg-primary`, or `border-info`, **DO IT.** This approach saves time and prevents unnecessary custom CSS files.</p>
                                    <a href="https://getbootstrap.com/docs/5.3/getting-started/introduction/" target="_blank" class="text-info fw-bold text-decoration-none">Bootstrap Official Docs &rarr;</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100 shadow-sm border-start border-4 border-info">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">Project Starters: The Jumpstart</h5>
                                    <p class="card-text small text-muted">Never build a page from a blank file. Use a starter template—it saves you 30 minutes of setup, handles responsiveness automatically, and provides proven navigation structure.</p>
                                    <a href="https://startbootstrap.com/" target="_blank" class="text-info fw-bold text-decoration-none">Start Bootstrap &rarr;</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100 shadow-sm border-start border-4 border-info">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">The Key to Responsiveness: Grid System</h5>
                                    <p class="card-text small text-muted">I cannot stress this enough: master the column classes (`col-md-6`, `col-lg-4`). Understanding the breakpoints is the difference between a broken mobile site and a clean professional one.</p>
                                    <a href="https://getbootstrap.com/docs/5.3/layout/grid/" target="_blank" class="text-info fw-bold text-decoration-none">Bootstrap Grid Docs &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>

                <div id="it-career" class="mt-5 pt-5">
                    <h2 class="fw-bold border-bottom pb-2 mb-4 text-primary"><i class="fas fa-user-tie me-3"></i> IT Career Advice: My Best Moves</h2>
                    <p class="text-secondary mb-4">My tips on career development. Always be learning, and always be documenting.</p>

                    <ul class="list-group list-group-flush mb-5 shadow-sm rounded">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1 fw-bold">Certifications: Choose Your Path</h5>
                                <small class="text-muted">CompTIA A+ and Network+ are your non-negotiables for general IT support. CCNA is the next essential step if you want to focus on high-level networking and infrastructure.</small>
                            </div>
                            <a href="https://www.comptia.org/certifications" target="_blank" class="btn btn-sm btn-outline-dark">Explore Certs</a>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1 fw-bold">The Power of Soft Skills</h5>
                                <small class="text-muted">Being technical isn't enough. Learning to communicate complex issues simply—especially to non-technical users—is what gets you promoted. Focus on clear, calm communication.</small>
                            </div>
                            <a href="https://www.linkedin.com/learning/" target="_blank" class="btn btn-sm btn-outline-dark">LinkedIn Learning</a>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1 fw-bold">Mastering the Interview</h5>
                                <small class="text-muted">When you're asked about a technical failure, focus on what you **learned** and how you **fixed it**. Frame every challenge as a learning opportunity, not a mistake.</small>
                            </div>
                            <a href="YOUR_INTERNAL_INTERVIEW_GUIDE" target="_blank" class="btn btn-sm btn-outline-dark">View My Guide</a>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1 fw-bold">Salary Negotiation: Know Your Worth</h5>
                                <small class="text-muted">Use Glassdoor to find the average salary in the Philippines for your specific role *before* your first interview. Always aim for the top of that competitive range.</small>
                            </div>
                            <a href="https://www.glassdoor.com/Salaries/index.htm" target="_blank" class="btn btn-sm btn-outline-dark">Glassdoor</a>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-1 fw-bold">The Critical Skill: Documentation</h5>
                                <small class="text-muted">As an IT staff, documenting *everything*—from network diagrams to troubleshooting steps—will save you and your team hundreds of hours. Make it a habit early on.</small>
                            </div>
                            <a href="YOUR_INTERNAL_DOCUMENTATION_TEMPLATE" target="_blank" class="btn btn-sm btn-outline-dark">My Documentation Template</a>
                        </li>
                    </ul>
                </div>

                <div class="mt-5 pt-4 text-center">
                    <a href="/resources.php" class="btn btn-lg btn-secondary shadow-lg me-3"><i class="fas fa-arrow-left me-2"></i> Back to Main Toolkit</a>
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