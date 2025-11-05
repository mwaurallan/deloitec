<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DELOITTE </title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        :root {
            --primary-color: #1a5d1a;
            --secondary-color: #f39c12;
            --dark-color: #2c3e50;
            --light-color: #f8f9fa;
        }
        
        body {
            font-family: 'Open Sans', sans-serif;
            color: #333;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
        }
        
        .navbar {
            background-color: rgba(44, 62, 80, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--secondary-color) !important;
        }
        
        .nav-link {
            color: white !important;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .nav-link:hover {
            color: var(--secondary-color) !important;
        }
        
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1504309092620-4d0ec72642c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80') no-repeat center center/cover;
            color: white;
            padding: 150px 0;
            position: relative;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(26, 93, 26, 0.7);
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s;
        }
        
        .btn-primary-custom:hover {
            background-color: #134413;
            border-color: #134413;
            transform: translateY(-3px);
        }
        
        .btn-secondary-custom {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            color: white;
        }
        
        .btn-secondary-custom:hover {
            background-color: #e67e22;
            border-color: #e67e22;
            color: white;
            transform: translateY(-3px);
        }
        
        .section-title {
            color: var(--primary-color);
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background-color: var(--secondary-color);
        }
        
        .service-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            height: 100%;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .service-icon {
            width: 80px;
            height: 80px;
            background-color: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
        }
        
        .project-img {
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s;
        }
        
        .project-card:hover .project-img {
            transform: scale(1.05);
        }
        
        .stats {
            background-color: var(--dark-color);
            color: white;
            padding: 60px 0;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--secondary-color);
        }
        
        .testimonial {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            position: relative;
        }
        
        .testimonial::before {
            content: '"';
            font-size: 4rem;
            color: var(--primary-color);
            position: absolute;
            top: -20px;
            left: 15px;
            font-weight: bold;
        }
        
        .team-member {
            text-align: center;
        }
        
        .team-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--primary-color);
            margin: 0 auto 15px;
        }
        
        .footer {
            background-color: var(--dark-color);
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer h5 {
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        
        .footer a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer a:hover {
            color: var(--secondary-color);
        }
        
        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background-color: rgba(255,255,255,0.1);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .social-icons a:hover {
            background-color: var(--secondary-color);
            transform: translateY(-3px);
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero {
                padding: 100px 0;
            }
        }
    </style>
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#"><i class=""></i>DELOITTE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <!-- <span class="navbar-toggler-icon></span> -->
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center hero-content">
                <div class="col-lg-6">
                    <h1>Building Your Future, Today</h1>
                    <p class="lead mb-4">Professional construction services with over 20 years of experience in residential and commercial projects.</p>
                    <div>
                        <a href="#contact" class="btn btn-primary-custom me-3">Get Free Quote</a>
                        <a href="#projects" class="btn btn-secondary-custom">View Projects</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center mt-4 mt-lg-0">
                    <div class="bg-white p-4 rounded shadow d-inline-block">
                        <h3 class="text-dark mb-3">Emergency Service</h3>
                        <p class="text-success fw-bold fs-4"><i class="fas fa-phone"></i> 0791449473</p>
                        <small class="text-muted">24/7 Emergency Response</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Services</h2>
                <p class="lead">Comprehensive construction solutions for all your building needs</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="service-card p-4">
                        <div class="service-icon">
                            <i class="fas fa-home"></i>
                        </div>
                        <h4 class="mb-3">Residential Construction</h4>
                        <p>From custom homes to renovations, we bring your dream home to life with quality craftsmanship and attention to detail.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="service-card p-4">
                        <div class="service-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h4 class="mb-3">Commercial Projects</h4>
                        <p>Office buildings, retail spaces, and industrial facilities built to your specifications and completed on schedule.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="service-card p-4">
                        <div class="service-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h4 class="mb-3">Renovations & Remodeling</h4>
                        <p>Transform your existing space with modern updates, structural improvements, and energy-efficient solutions.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="service-card p-4">
                        <div class="service-icon">
                            <i class="fas fa-road"></i>
                        </div>
                        <h4 class="mb-3">Infrastructure</h4>
                        <p>Road construction, bridges, drainage systems, and other civil engineering projects executed with precision.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="service-card p-4">
                        <div class="service-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h4 class="mb-3">Green Building</h4>
                        <p>Sustainable construction practices using eco-friendly materials and energy-efficient designs for a greener future.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="service-card p-4">
                        <div class="service-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="mb-3">Safety & Compliance</h4>
                        <p>Full adherence to building codes, safety standards, and regulatory requirements on every project.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="stat-number">500+</div>
                    <p class="mb-0">Projects Completed</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">20+</div>
                    <p class="mb-0">Years Experience</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">150+</div>
                    <p class="mb-0">Skilled Workers</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="stat-number">98%</div>
                    <p class="mb-0">Client Satisfaction</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Recent Projects</h2>
                <p class="lead">Take a look at some of our completed construction projects</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card project-card border-0 shadow">
                        <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top project-img" alt="Luxury Residence">
                        <div class="card-body">
                            <h5 class="card-title">Luxury Waterfront Residence</h5>
                            <p class="card-text">A 5,000 sq ft custom home with panoramic ocean views and premium finishes.</p>
                            <span class="badge bg-success">Completed 2024</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card project-card border-0 shadow">
                        <img src="https://images.unsplash.com/photo-1486401899868-0e435ed85128?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top project-img" alt="Office Building">
                        <div class="card-body">
                            <h5 class="card-title">Downtown Office Complex</h5>
                            <p class="card-text">Modern 10-story commercial building with sustainable design features.</p>
                            <span class="badge bg-success">Completed 2023</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4">
                    <div class="card project-card border-0 shadow">
                        <img src="https://images.unsplash.com/photo-1581093450021-4a7360e9a6b5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="card-img-top project-img" alt="Bridge Project">
                        <div class="card-body">
                            <h5 class="card-title">River Bridge Reconstruction</h5>
                            <p class="card-text">Major infrastructure project improving traffic flow and safety.</p>
                            <span class="badge bg-success">Completed 2023</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="#" class="btn btn-primary-custom">View All Projects</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1581092580496-e0d23cbdf1dc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded shadow" alt="Construction Team">
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title">Why Choose BuildPro?</h2>
                    <p class="lead">We are committed to delivering exceptional construction services with integrity, quality, and innovation.</p>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                <i class="fas fa-check-circle text-success me-3 mt-1"></i>
                                <div>
                                    <h5>Licensed & Insured</h5>
                                    <p class="mb-0">Fully certified with comprehensive insurance coverage</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                <i class="fas fa-award text-success me-3 mt-1"></i>
                                <div>
                                    <h5>Award Winning</h5>
                                    <p class="mb-0">Multiple industry awards for excellence in construction</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                <i class="fas fa-clock text-success me-3 mt-1"></i>
                                <div>
                                    <h5>On-Time Delivery</h5>
                                    <p class="mb-0">98% of projects completed on or before deadline</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                <i class="fas fa-dollar-sign text-success me-3 mt-1"></i>
                                <div>
                                    <h5>Competitive Pricing</h5>
                                    <p class="mb-0">Fair and transparent pricing with no hidden costs</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonials Section -->
    <section id="testimonials" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Client Testimonials</h2>
                <p class="lead">What our clients say about working with us</p>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="testimonial">
                        <p>"BuildPro transformed our outdated office into a modern workspace. The project was completed on time and within budget. Highly recommend!"</p>
                        <div class="mt-3">
                            <strong>- David Chen, TechStart Inc.</strong>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="testimonial">
                        <p>"The attention to detail and quality of workmanship on our custom home was exceptional. The team was professional throughout the entire process."</p>
                        <div class="mt-3">
                            <strong>- Emily Rodriguez</strong>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="testimonial">
                        <p>"As a property developer, I've worked with many contractors. BuildPro stands out for their reliability, communication, and superior results."</p>
                        <div class="mt-3">
                            <strong>- Robert Williams, Williams Properties</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Get In Touch</h2>
                <p class="lead">Ready to start your project? Contact us for a free consultation</p>
            </div>
            
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control" placeholder="Your Email" required>
                            </div>
                            <div class="col-md-6">
                                <input type="tel" class="form-control" placeholder="Phone Number">
                            </div>
                            <div class="col-md-6">
                                <select class="form-select">
                                    <option>Project Type</option>
                                    <option>Residential</option>
                                    <option>Commercial</option>
                                    <option>Renovation</option>
                                    <option>Infrastructure</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <textarea class="form-control" rows="5" placeholder="Tell us about your project"></textarea>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary-custom px-5">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-md-4 text-center mb-4">
                    <i class="fas fa-map-marker-alt text-primary fs-2 mb-3"></i>
                    <h5>Office Location</h5>
                    <p>UTHIRU<br>Dagoreti District</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <i class="fas fa-phone text-primary fs-2 mb-3"></i>
                    <h5>Call Us</h5>
                    <p>1-800-BUILD-PRO<br>Mon-Fri 8am-6pm</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <i class="fas fa-envelope text-primary fs-2 mb-3"></i>
                    <h5>Email Us</h5>
                    <p>info@buildpro.com<br>24/7 Response</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><i class="fas fa-hard-hat me-2"></i>BuildPro Construction</h5>
                    <p>Building excellence since 2003. Your trusted partner for all construction needs in residential, commercial, and infrastructure projects.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#projects">Projects</a></li>
                        <li><a href="#about">About</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Company</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Safety</a></li>
                        <li><a href="#">Sustainability</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Certifications</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-light text-dark">ISO 9001</span>
                        <span class="badge bg-light text-dark">OSHA Certified</span>
                        <span class="badge bg-light text-dark">LEED Accredited</span>
                        <span class="badge bg-light text-dark">BBB A+ Rated</span>
                    </div>
                    <p class="mt-3"><small>Licensed • Bonded • Insured</small></p>
                </div>
            </div>
            <hr class="bg-light">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2025 BuildPro Construction. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-light me-3">Privacy Policy</a>
                    <a href="#" class="text-light">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Smooth scrolling for navigation links -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Add active class to navigation links
        window.addEventListener('scroll', function() {
            let fromTop = window.scrollY + 100;
            
            document.querySelectorAll('.navbar-nav a').forEach(link => {
                let section = document.querySelector(link.hash);
                if (section.offsetTop <= fromTop && section.offsetTop + section.offsetHeight > fromTop) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>