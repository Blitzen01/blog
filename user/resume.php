<?php
    // Standard includes
    include "../assets/cdn/cdn_links.php"; 
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title contenteditable="true">Ron Justin - Professional Resume</title>
        <link rel="stylesheet" href="../assets/style/main_style.css">
        
        <style>
            /* Custom CSS for Resume */
            .profile-container {
                position: relative;
                display: inline-block;
                cursor: pointer; /* Indicates it's clickable */
            }
            .profile-picture {
                width: 150px;
                height: 150px;
                object-fit: cover;
                border: 4px solid var(--bs-primary);
                transition: opacity 0.3s;
            }
            .profile-container:hover .profile-picture {
                opacity: 0.8;
            }
            .section-title {
                color: #2c3e50;
                font-size: 1.5rem;
                border-bottom: 2px solid #3498db;
                padding-bottom: 5px;
                margin-bottom: 20px;
            }
            .job-title {
                color: var(--bs-primary);
            }
            .skill-badge {
                margin-right: 5px;
                margin-bottom: 5px;
            }
            .resume-sidebar {
                background-color: #ecf0f1; /* Light gray background */
                padding: 30px 20px;
            }
            /* Style to clearly indicate editable text areas */
            [contenteditable="true"]:focus {
                outline: 2px solid #3498db;
                background-color: #f7fbff;
            }

            @media print {
                .container {
                    width: 100%;
                    max-width: none;
                }
                .resume-sidebar {
                    background-color: #fff !important; /* Remove background color when printing */
                }
                .section-title {
                    border-bottom-color: #000 !important;
                }
                /* Hide navigation elements, buttons, and input field on print */
                header, footer, .btn-print, .profile-upload {
                    display: none !important;
                }
                /* Ensure all contenteditable elements print normally */
                [contenteditable="true"]:focus {
                    outline: none !important;
                    background-color: transparent !important;
                }
            }
        </style>
    </head>

    <body>
        <?php include "../nav/user_header.php"; ?>
        
        <div class="mt-5 pt-5"></div>
        
        <section class="py-5">
            <div class="container bg-white shadow rounded-lg p-0">
                <div class="row g-0">
                    
                    <div class="col-lg-4 resume-sidebar">
                        
                        <div class="text-center mb-4">
                            <input type="file" id="profile-upload" accept="image/*" class="d-none profile-upload">
                            
                            <div class="profile-container" onclick="document.getElementById('profile-upload').click()">
                                <img src="https://via.placeholder.com/150/3498db/FFFFFF?text=Upload+Image" 
                                     alt="Ron Justin Profile" 
                                     class="img-fluid rounded-circle profile-picture mb-3" 
                                     id="profile-image">
                            </div>

                            <h2 class="fw-bold text-dark" contenteditable="true">Ron Justin DG.</h2>
                            <p class="lead text-primary" contenteditable="true">IT Staff / Web Developer</p>
                        </div>

                        <h3 class="section-title"><i class="fas fa-address-card me-2"></i> Contact</h3>
                        <ul class="list-unstyled small">
                            <li class="mb-2"><i class="fas fa-envelope me-2 text-primary"></i> <span contenteditable="true">your.email@gmail.com</span></li>
                            <li class="mb-2"><i class="fas fa-phone me-2 text-primary"></i> <span contenteditable="true">(63) 9XX XXX XXXX</span></li>
                            <li class="mb-2"><i class="fas fa-map-marker-alt me-2 text-primary"></i> <span contenteditable="true">Kawit, Cavite, Philippines</span></li>
                            <li class="mb-2"><i class="fab fa-linkedin me-2 text-primary"></i> <span contenteditable="true">/in/yourlinkedin</span></li>
                            <li class="mb-2"><i class="fab fa-github me-2 text-primary"></i> <span contenteditable="true">/yourgithub</span></li>
                        </ul>
                        
                        <hr class="my-4">

                        <h3 class="section-title"><i class="fas fa-laptop-code me-2"></i> Technical Skills</h3>
                        <div class="d-flex flex-wrap" contenteditable="true">
                            <span class="badge bg-primary skill-badge">PHP</span>
                            <span class="badge bg-primary skill-badge">HTML5/CSS3</span>
                            <span class="badge bg-primary skill-badge">Bootstrap 5</span>
                            <span class="badge bg-primary skill-badge">JavaScript</span>
                            <span class="badge bg-info skill-badge">MySQL/MariaDB</span>
                            <span class="badge bg-warning text-dark skill-badge">Networking (CCNA)</span>
                            <span class="badge bg-warning text-dark skill-badge">Troubleshooting</span>
                            <span class="badge bg-warning text-dark skill-badge">Active Directory</span>
                            <span class="badge bg-secondary skill-badge">Virtualization</span>
                        </div>

                        <hr class="my-4">

                        <h3 class="section-title"><i class="fas fa-language me-2"></i> Languages</h3>
                        <ul class="list-unstyled small" contenteditable="true">
                            <li>Tagalog (Native)</li>
                            <li>English (Professional Working Proficiency)</li>
                        </ul>

                    </div>
                    
                    <div class="col-lg-8 p-4 p-md-5">

                        <h3 class="section-title"><i class="fas fa-user-tie me-2"></i> Summary</h3>
                        <p class="text-muted" contenteditable="true">Highly dedicated and results-oriented IT Staff with 3+ years of experience in system maintenance, network troubleshooting, and security implementation. Proven ability to transition between hands-on IT support and dynamic web development using PHP, Bootstrap, and MySQL. Seeking a role that leverages technical expertise in both infrastructure and modern web technologies.</p>

                        <h3 class="section-title mt-5"><i class="fas fa-briefcase me-2"></i> Experience</h3>
                        
                        <div class="mb-4 border-start border-primary border-4 ps-3">
                            <h5 class="fw-bold mb-0" contenteditable="true">IT Staff / Web Developer</h5>
                            <p class="job-title mb-1" contenteditable="true">Company Name | 2022 - Present</p>
                            <ul class="text-muted small" contenteditable="true">
                                <li>Managed the company's internal network infrastructure, ensuring 99.9% uptime for critical business systems.</li>
                                <li>Developed and maintained the company's asset management system using **PHP, Bootstrap 5, and MySQL**, improving asset tracking efficiency by 40%.</li>
                                <li>Provided technical support and troubleshooting for hardware, software, and networking issues for 50+ users.</li>
                                <li>Implemented security protocols, including firewall configuration and user access controls (Active Directory).</li>
                            </ul>
                        </div>
                        
                        <div class="mb-4 border-start border-primary border-4 ps-3">
                            <h5 class="fw-bold mb-0" contenteditable="true">Junior Network Technician</h5>
                            <p class="job-title mb-1" contenteditable="true">Previous Company | 2020 - 2022</p>
                            <ul class="text-muted small" contenteditable="true">
                                <li>Assisted in the configuration and deployment of Cisco routers and switches (CCNA exposure).</li>
                                <li>Performed preventive maintenance on servers and client workstations.</li>
                                <li>Documented network topology and troubleshooting procedures.</li>
                            </ul>
                        </div>
                        
                        <h3 class="section-title mt-5"><i class="fas fa-graduation-cap me-2"></i> Education</h3>
                        
                        <div class="mb-4 border-start border-success border-4 ps-3" contenteditable="true">
                            <h5 class="fw-bold mb-0">Bachelor of Science in Information Technology</h5>
                            <p class="text-muted mb-1">University Name | 2016 - 2020</p>
                        </div>
                        
                        <h3 class="section-title mt-5"><i class="fas fa-certificate me-2"></i> Certifications</h3>
                        <div class="row small text-muted" contenteditable="true">
                            <div class="col-md-6 mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i> **CompTIA A+** (Issued 2023)
                            </div>
                            <div class="col-md-6 mb-2">
                                <i class="fas fa-check-circle text-success me-2"></i> **Cisco Certified Network Associate (CCNA)** (In Progress)
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <button class="btn btn-lg btn-primary shadow-lg btn-print" onclick="window.print()"><i class="fas fa-print me-2"></i> Print / Download PDF</button>
                <a href="resources.php" class="btn btn-lg btn-secondary ms-3"><i class="fas fa-tools me-2"></i> Back to Resources</a>
            </div>

        </section>

        <?php include "../nav/user_footer.php"; ?>
        
        <script>
            // JavaScript for handling image upload
            document.getElementById('profile-upload').addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('profile-image').src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
            
            // To make list items and divs editable, we add the contenteditable attribute
            // Note: I've added contenteditable="true" directly in the HTML above for simplicity.
        </script>
    </body>
</html>