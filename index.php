<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopQXToday - Professional Exterior Design Services | Transform Your Outdoor Space</title>
    <meta name="description" content="ShopQXToday offers comprehensive exterior design services including landscape architecture, outdoor renovations, garden planning, and property enhancement solutions. Transform your outdoor spaces with our expert team.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .qx7main-container {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .nav8x-header {
            background: linear-gradient(135deg, #2c5530, #4a7c59);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav8x-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo9z-brand {
            color: white;
            font-size: 1.8rem;
            font-weight: bold;
            text-decoration: none;
        }

        .menu4k-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .menu4k-links a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }

        .menu4k-links a:hover {
            color: #90c695;
        }

        .hero3m-section {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 80px;
        }

        .hero3m-content {
            max-width: 800px;
            padding: 0 2rem;
        }

        .hero3m-title {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero3m-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta6p-button {
            background: #ff6b35;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .cta6p-button:hover {
            background: #e55a2b;
        }

        .services2w-section {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .container5r-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section1q-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c5530;
        }

        .services2w-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .service7t-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .service7t-card:hover {
            transform: translateY(-5px);
        }

        .service7t-icon {
            width: 60px;
            height: 60px;
            background: #4a7c59;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            color: white;
            font-size: 1.5rem;
        }

        .about8n-section {
            padding: 80px 0;
            background: white;
        }

        .about8n-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about8n-text h2 {
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
            color: #2c5530;
        }

        .about8n-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }

        .history4x-section {
            padding: 80px 0;
            background: #e8f5e8;
        }

        .timeline9k-container {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline9k-item {
            background: white;
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            position: relative;
        }

        .timeline9k-year {
            background: #ff6b35;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 1rem;
            font-weight: bold;
        }

        .projects3y-section {
            padding: 80px 0;
            background: white;
        }

        .projects3y-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
        }

        .project5u-card {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            height: 300px;
        }

        .project5u-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .project5u-card:hover .project5u-image {
            transform: scale(1.1);
        }

        .project5u-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
            padding: 2rem;
        }

        .reviews6h-section {
            padding: 80px 0;
            background: #f8f9fa;
        }

        .reviews6h-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .review8m-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .review8m-stars {
            color: #ffc107;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        .review8m-author {
            font-weight: bold;
            color: #2c5530;
            margin-top: 1rem;
        }

        .process7j-section {
            padding: 80px 0;
            background: white;
        }

        .process7j-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .step9l-item {
            text-align: center;
            padding: 2rem;
        }

        .step9l-number {
            width: 60px;
            height: 60px;
            background: #ff6b35;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .contact2d-section {
            padding: 80px 0;
            background: #2c5530;
            color: white;
        }

        .contact2d-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .contact2d-form {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
        }

        .form3s-group {
            margin-bottom: 1.5rem;
        }

        .form3s-input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form3s-textarea {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            height: 120px;
            resize: vertical;
        }

        .footer1a-section {
            background: #1a3a1d;
            color: white;
            padding: 40px 0 20px;
        }

        .footer1a-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer1a-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #4a7c59;
            opacity: 0.8;
        }

        .phone4z-link {
            color: #90c695;
            text-decoration: none;
            font-weight: bold;
        }

        .phone4z-link:hover {
            color: white;
        }

        .modal6x-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal6x-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal6x-close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 2rem;
            cursor: pointer;
            color: #666;
        }

        .modal6x-close:hover {
            color: #000;
        }

        .expertise5v-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #e8f5e8, #f0f8f0);
        }

        .expertise5v-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .expertise5v-item {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .expertise5v-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .expertise5v-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #4a7c59, #2c5530);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 2rem;
        }

        @media (max-width: 768px) {
            .menu4k-links {
                display: none;
            }
            
            .hero3m-title {
                font-size: 2.5rem;
            }
            
            .about8n-content {
                grid-template-columns: 1fr;
            }
            
            .contact2d-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="qx7main-container">
        <!-- Navigation -->
        <nav class="nav8x-header">
            <div class="nav8x-container">
                <a href="#home" class="logo9z-brand">ShopQXToday</a>
                <ul class="menu4k-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#history">History</a></li>
                    <li><a href="#projects">Projects</a></li>
                    <li><a href="#expertise">Expertise</a></li>
                    <li><a href="#process">Process</a></li>
                    <li><a href="#reviews">Reviews</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
        </nav>

        <!-- Hero Section -->
        <section id="home" class="hero3m-section">
            <div class="hero3m-content">
                <h1 class="hero3m-title">Transform Your Outdoor Space</h1>
                <p class="hero3m-subtitle">Professional exterior design services that bring your vision to life. From concept to completion, we create stunning outdoor environments.</p>
                <a href="#contact" class="cta6p-button">Get Started Today</a>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="services2w-section">
            <div class="container5r-wrapper">
                <h2 class="section1q-title">Our Services</h2>
                <div class="services2w-grid">
                    <div class="service7t-card">
                        <div class="service7t-icon">🏡</div>
                        <h3>Residential Exterior Design</h3>
                        <p>Complete home exterior makeovers including siding, roofing, windows, and architectural elements that enhance curb appeal and property value.</p>
                    </div>
                    <div class="service7t-card">
                        <div class="service7t-icon">🌿</div>
                        <h3>Landscape Architecture</h3>
                        <p>Professional landscape design and planning services that create harmonious outdoor spaces blending natural beauty with functional design.</p>
                    </div>
                    <div class="service7t-card">
                        <div class="service7t-icon">🏢</div>
                        <h3>Commercial Properties</h3>
                        <p>Business exterior design solutions that create impressive first impressions and reflect your company's professional image and brand identity.</p>
                    </div>
                    <div class="service7t-card">
                        <div class="service7t-icon">🎨</div>
                        <h3>Color Consultation</h3>
                        <p>Expert color selection and coordination services to ensure your exterior palette complements architectural style and surrounding environment.</p>
                    </div>
                    <div class="service7t-card">
                        <div class="service7t-icon">🔧</div>
                        <h3>Renovation Planning</h3>
                        <p>Comprehensive renovation planning and project management to ensure your exterior transformation is completed on time and within budget.</p>
                    </div>
                    <div class="service7t-card">
                        <div class="service7t-icon">📐</div>
                        <h3>3D Visualization</h3>
                        <p>Advanced 3D modeling and rendering services that allow you to see your project before construction begins, ensuring perfect results.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="about8n-section">
            <div class="container5r-wrapper">
                <div class="about8n-content">
                    <div class="about8n-text">
                        <h2>About ShopQXToday</h2>
                        <p>With over two decades of experience in exterior design, ShopQXToday has established itself as a trusted partner for homeowners and businesses seeking exceptional outdoor transformations.</p>
                        <p>Our team of certified designers and architects brings creativity, technical expertise, and attention to detail to every project. We believe that great exterior design should be both beautiful and functional, creating spaces that enhance daily life while increasing property value.</p>
                        <p>From initial consultation to final installation, we work closely with our clients to ensure their vision becomes reality. Our commitment to quality craftsmanship and customer satisfaction has earned us recognition throughout the region.</p>
                    </div>
                    <img src="https://images.pexels.com/photos/323780/pexels-photo-323780.jpeg" alt="Professional exterior design team at work" class="about8n-image">
                </div>
            </div>
        </section>

        <!-- History Section -->
        <section id="history" class="history4x-section">
            <div class="container5r-wrapper">
                <h2 class="section1q-title">Our Journey</h2>
                <div class="timeline9k-container">
                    <div class="timeline9k-item">
                        <div class="timeline9k-year">2003</div>
                        <h3>Company Founded</h3>
                        <p>ShopQXToday was established by Marcus Chen and Sarah Rodriguez, two passionate architects who shared a vision of transforming outdoor spaces through innovative design.</p>
                    </div>
                    <div class="timeline9k-item">
                        <div class="timeline9k-year">2007</div>
                        <h3>First Major Commercial Project</h3>
                        <p>Completed our first large-scale commercial exterior renovation for Riverside Business Park, establishing our reputation in the commercial sector.</p>
                    </div>
                    <div class="timeline9k-item">
                        <div class="timeline9k-year">2012</div>
                        <h3>Sustainable Design Initiative</h3>
                        <p>Launched our green building program, incorporating eco-friendly materials and energy-efficient design principles into all our projects.</p>
                    </div>
                    <div class="timeline9k-item">
                        <div class="timeline9k-year">2018</div>
                        <h3>Technology Integration</h3>
                        <p>Introduced advanced 3D modeling and virtual reality visualization tools, allowing clients to experience their designs before construction begins.</p>
                    </div>
                    <div class="timeline9k-item">
                        <div class="timeline9k-year">2023</div>
                        <h3>Regional Expansion</h3>
                        <p>Expanded operations to serve clients across three states, with satellite offices and a growing team of design professionals.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="projects" class="projects3y-section">
            <div class="container5r-wrapper">
                <h2 class="section1q-title">Featured Projects</h2>
                <div class="projects3y-grid">
                    <div class="project5u-card">
                        <img src="https://images.pexels.com/photos/1396132/pexels-photo-1396132.jpeg" alt="Modern residential exterior renovation" class="project5u-image">
                        <div class="project5u-overlay">
                            <h3>Hillside Residence Makeover</h3>
                            <p>Complete exterior transformation featuring contemporary materials and sustainable landscaping.</p>
                        </div>
                    </div>
                    <div class="project5u-card">
                        <img src="https://images.pexels.com/photos/323705/pexels-photo-323705.jpeg" alt="Commercial building exterior design" class="project5u-image">
                        <div class="project5u-overlay">
                            <h3>Corporate Headquarters</h3>
                            <p>Professional office building exterior design emphasizing clean lines and energy efficiency.</p>
                        </div>
                    </div>
                    <div class="project5u-card">
                        <img src="https://images.pexels.com/photos/1396118/pexels-photo-1396118.jpeg" alt="Garden landscape design project" class="project5u-image">
                        <div class="project5u-overlay">
                            <h3>Botanical Garden Entrance</h3>
                            <p>Landscape architecture project creating an inviting entrance with native plant selections.</p>
                        </div>
                    </div>
                    <div class="project5u-card">
                        <img src="https://images.pexels.com/photos/323772/pexels-photo-323772.jpeg" alt="Historic building restoration" class="project5u-image">
                        <div class="project5u-overlay">
                            <h3>Heritage Building Restoration</h3>
                            <p>Careful restoration preserving historical character while adding modern functionality.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Expertise Section -->
        <section id="expertise" class="expertise5v-section">
            <div class="container5r-wrapper">
                <h2 class="section1q-title">Areas of Expertise</h2>
                <div class="expertise5v-grid">
                    <div class="expertise5v-item">
                        <div class="expertise5v-icon">🏗️</div>
                        <h3>Structural Integration</h3>
                        <p>Expert knowledge in integrating design elements with existing structures while maintaining safety and building code compliance.</p>
                    </div>
                    <div class="expertise5v-item">
                        <div class="expertise5v-icon">🌱</div>
                        <h3>Sustainable Materials</h3>
                        <p>Specialization in eco-friendly building materials and sustainable design practices that reduce environmental impact.</p>
                    </div>
                    <div class="expertise5v-item">
                        <div class="expertise5v-icon">💡</div>
                        <h3>Smart Technology</h3>
                        <p>Integration of smart home technology and automated systems into exterior design for enhanced functionality and convenience.</p>
                    </div>
                    <div class="expertise5v-item">
                        <div class="expertise5v-icon">🎯</div>
                        <h3>Project Management</h3>
                        <p>Comprehensive project coordination ensuring timely completion, budget adherence, and quality control throughout the process.</p>
                    </div>
                    <div class="expertise5v-item">
                        <div class="expertise5v-icon">🔍</div>
                        <h3>Site Analysis</h3>
                        <p>Thorough evaluation of environmental factors, soil conditions, and climate considerations for optimal design solutions.</p>
                    </div>
                    <div class="expertise5v-item">
                        <div class="expertise5v-icon">📋</div>
                        <h3>Permit Navigation</h3>
                        <p>Expert handling of building permits, zoning requirements, and regulatory compliance for smooth project approval.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Process Section -->
        <section id="process" class="process7j-section">
            <div class="container5r-wrapper">
                <h2 class="section1q-title">Our Design Process</h2>
                <div class="process7j-steps">
                    <div class="step9l-item">
                        <div class="step9l-number">1</div>
                        <h3>Initial Consultation</h3>
                        <p>We meet with you to understand your vision, needs, and budget requirements for your exterior design project.</p>
                    </div>
                    <div class="step9l-item">
                        <div class="step9l-number">2</div>
                        <h3>Site Assessment</h3>
                        <p>Our team conducts a thorough evaluation of your property, analyzing existing conditions and potential opportunities.</p>
                    </div>
                    <div class="step9l-item">
                        <div class="step9l-number">3</div>
                        <h3>Design Development</h3>
                        <p>We create detailed design concepts and 3D visualizations to help you see the potential of your space.</p>
                    </div>
                    <div class="step9l-item">
                        <div class="step9l-number">4</div>
                        <h3>Material Selection</h3>
                        <p>Together we choose the perfect materials, colors, and finishes that align with your style and budget.</p>
                    </div>
                    <div class="step9l-item">
                        <div class="step9l-number">5</div>
                        <h3>Project Implementation</h3>
                        <p>Our experienced team manages the entire construction process, ensuring quality and timeline adherence.</p>
                    </div>
                    <div class="step9l-item">
                        <div class="step9l-number">6</div>
                        <h3>Final Walkthrough</h3>
                        <p>We conduct a comprehensive review with you to ensure every detail meets your expectations and our standards.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Reviews Section -->
        <section id="reviews" class="reviews6h-section">
            <div class="container5r-wrapper">
                <h2 class="section1q-title">Client Reviews</h2>
                <div class="reviews6h-grid">
                    <div class="review8m-card">
                        <div class="review8m-stars">★★★★★</div>
                        <p>"ShopQXToday transformed our home's exterior beyond our wildest dreams. The attention to detail and professional service was outstanding throughout the entire process."</p>
                        <div class="review8m-author">- Jennifer Martinez</div>
                    </div>
                    <div class="review8m-card">
                        <div class="review8m-stars">★★★★★</div>
                        <p>"The team's expertise in sustainable design helped us create an eco-friendly exterior that looks amazing and reduces our energy costs. Highly recommended!"</p>
                        <div class="review8m-author">- David Thompson</div>
                    </div>
                    <div class="review8m-card">
                        <div class="review8m-stars">★★★★★</div>
                        <p>"From initial consultation to project completion, ShopQXToday exceeded our expectations. The 3D visualizations helped us make confident decisions."</p>
                        <div class="review8m-author">- Lisa Chen</div>
                    </div>
                    <div class="review8m-card">
                        <div class="review8m-stars">★★★★★</div>
                        <p>"Our commercial property renovation was completed on time and within budget. The new exterior has significantly improved our business image."</p>
                        <div class="review8m-author">- Robert Williams</div>
                    </div>
                    <div class="review8m-card">
                        <div class="review8m-stars">★★★★★</div>
                        <p>"The landscape design perfectly complements our home's architecture. Every plant and material was carefully selected for our specific climate."</p>
                        <div class="review8m-author">- Amanda Foster</div>
                    </div>
                    <div class="review8m-card">
                        <div class="review8m-stars">★★★★★</div>
                        <p>"Professional, creative, and reliable. ShopQXToday delivered exactly what they promised and the results speak for themselves."</p>
                        <div class="review8m-author">- Michael Rodriguez</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact2d-section">
            <div class="container5r-wrapper">
                <h2 class="section1q-title" style="color: white;">Get In Touch</h2>
                <div class="contact2d-content">
                    <div class="contact2d-info">
                        <h3>Ready to Transform Your Space?</h3>
                        <p>Contact us today for a free consultation and let's discuss how we can bring your exterior design vision to life.</p>
                        <div style="margin: 2rem 0;">
                            <p><strong>Phone:</strong> <a href="tel:+15551234567" class="phone4z-link">(555) 123-4567</a></p>
                            <p><strong>Email:</strong> info@shopqxtoday.com</p>
                            <p><strong>Address:</strong> 2847 Oak Ridge Boulevard, Suite 200, Greenfield, CA 93927</p>
                            <p><strong>Hours:</strong> Monday - Friday: 8:00 AM - 6:00 PM</p>
                        </div>
                    </div>
                    <form class="contact2d-form">
                        <div class="form3s-group">
                            <input type="text" class="form3s-input" placeholder="Your Name" required>
                        </div>
                        <div class="form3s-group">
                            <input type="email" class="form3s-input" placeholder="Your Email" required>
                        </div>
                        <div class="form3s-group">
                            <input type="tel" class="form3s-input" placeholder="Your Phone">
                        </div>
                        <div class="form3s-group">
                            <textarea class="form3s-textarea" placeholder="Tell us about your project..." required></textarea>
                        </div>
                        <button type="submit" class="cta6p-button" style="width: 100%;">Send Message</button>
                    </form>
                </div>
            </div>
        </section>

                <!-- Footer -->
        <footer class="footer1a-section">
            <div class="container5r-wrapper">
                <div class="footer1a-content">
                    <div>
                        <h3>ShopQXToday</h3>
                        <p>Professional exterior design services transforming outdoor spaces with creativity, expertise, and attention to detail.</p>
                        <p>Licensed • Insured • Certified</p>
                    </div>
                    <div>
                        <h4>Services</h4>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin: 0.5rem 0;"><a href="#services" style="color: #90c695; text-decoration: none;">Residential Design</a></li>
                            <li style="margin: 0.5rem 0;"><a href="#services" style="color: #90c695; text-decoration: none;">Landscape Architecture</a></li>
                            <li style="margin: 0.5rem 0;"><a href="#services" style="color: #90c695; text-decoration: none;">Commercial Properties</a></li>
                            <li style="margin: 0.5rem 0;"><a href="#services" style="color: #90c695; text-decoration: none;">3D Visualization</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4>Company</h4>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin: 0.5rem 0;"><a href="#about" style="color: #90c695; text-decoration: none;">About Us</a></li>
                            <li style="margin: 0.5rem 0;"><a href="#history" style="color: #90c695; text-decoration: none;">Our History</a></li>
                            <li style="margin: 0.5rem 0;"><a href="#projects" style="color: #90c695; text-decoration: none;">Portfolio</a></li>
                            <li style="margin: 0.5rem 0;"><a href="#reviews" style="color: #90c695; text-decoration: none;">Reviews</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4>Contact Info</h4>
                        <p><strong>Phone:</strong> <a href="tel:+15551234567" class="phone4z-link">(555) 123-4567</a></p>
                        <p><strong>Email:</strong> info@shopqxtoday.com</p>
                        <p><strong>Address:</strong> 2847 Oak Ridge Boulevard<br>Suite 200, Greenfield, CA 93927</p>
                        <p style="margin-top: 1rem;">
                            <a href="#" onclick="openModal('privacy')" style="color: #90c695; text-decoration: none; margin-right: 1rem;">Privacy Policy</a>
                            <a href="#" onclick="openModal('terms')" style="color: #90c695; text-decoration: none;">Terms of Service</a>
                        </p>
                    </div>
                </div>
                <div class="footer1a-bottom">
                    <p>© 2024 ShopQXToday. All rights reserved. | CA License #EXT-2024-789 | Bonded & Insured</p>
                </div>
            </div>
        </footer>

        <!-- Privacy Policy Modal -->
        <div id="privacy-modal" class="modal6x-overlay">
            <div class="modal6x-content">
                <span class="modal6x-close" onclick="closeModal('privacy')">×</span>
                <h2>Privacy Policy</h2>
                <p><strong>Effective Date:</strong> January 1, 2024</p>
                
                <h3>Information We Collect</h3>
                <p>ShopQXToday collects information you provide directly to us, such as when you contact us for services, request consultations, or submit project inquiries. This may include your name, email address, phone number, property address, and project details.</p>
                
                <h3>How We Use Your Information</h3>
                <p>We use the information we collect to:</p>
                <ul>
                    <li>Provide exterior design services and consultations</li>
                    <li>Communicate with you about your projects</li>
                    <li>Send project updates and service information</li>
                    <li>Improve our services and customer experience</li>
                    <li>Comply with legal obligations</li>
                </ul>
                
                <h3>Information Sharing</h3>
                <p>We do not sell, trade, or rent your personal information to third parties. We may share your information with trusted contractors and suppliers only as necessary to complete your project, and they are bound by confidentiality agreements.</p>
                
                <h3>Data Security</h3>
                <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
                
                <h3>Your Rights</h3>
                <p>You have the right to access, update, or delete your personal information. You may also opt out of marketing communications at any time by contacting us directly.</p>
                
                <h3>Contact Us</h3>
                <p>If you have questions about this Privacy Policy, please contact us at info@shopqxtoday.com or (555) 123-4567.</p>
            </div>
        </div>

        <!-- Terms of Service Modal -->
        <div id="terms-modal" class="modal6x-overlay">
            <div class="modal6x-content">
                <span class="modal6x-close" onclick="closeModal('terms')">×</span>
                <h2>Terms of Service</h2>
                <p><strong>Effective Date:</strong> January 1, 2024</p>
                
                <h3>Agreement to Terms</h3>
                <p>By engaging ShopQXToday for exterior design services, you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our services.</p>
                
                <h3>Services Description</h3>
                <p>ShopQXToday provides professional exterior design services including but not limited to residential and commercial exterior design, landscape architecture, renovation planning, color consultation, and 3D visualization services.</p>
                
                <h3>Client Responsibilities</h3>
                <p>Clients are responsible for:</p>
                <ul>
                    <li>Providing accurate property information and access</li>
                    <li>Obtaining necessary permits where required</li>
                    <li>Making timely payments according to agreed schedules</li>
                    <li>Communicating changes or concerns promptly</li>
                    <li>Ensuring property access for our team during project execution</li>
                </ul>
                
                <h3>Payment Terms</h3>
                <p>Payment schedules will be outlined in individual project contracts. Late payments may incur additional fees. We reserve the right to suspend services for overdue accounts.</p>
                
                <h3>Project Changes</h3>
                <p>Changes to approved designs may result in additional costs and timeline adjustments. All changes must be approved in writing before implementation.</p>
                
                <h3>Warranties and Limitations</h3>
                <p>We warrant our design services for a period of one year from project completion. Our liability is limited to the total contract value. We are not responsible for issues arising from client-requested deviations from our recommendations.</p>
                
                <h3>Intellectual Property</h3>
                <p>All design concepts, plans, and materials created by ShopQXToday remain our intellectual property until full payment is received. Clients receive usage rights for their specific property only.</p>
                
                <h3>Termination</h3>
                <p>Either party may terminate services with written notice. Clients are responsible for payment of all work completed up to the termination date.</p>
                
                <h3>Governing Law</h3>
                <p>These terms are governed by the laws of the State of California. Any disputes will be resolved through binding arbitration in Monterey County, California.</p>
                
                <h3>Contact Information</h3>
                <p>For questions regarding these terms, contact us at info@shopqxtoday.com or (555) 123-4567.</p>
            </div>
        </div>
    </div>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Modal functions
        function openModal(type) {
            document.getElementById(type + '-modal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal(type) {
            document.getElementById(type + '-modal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal6x-overlay')) {
                event.target.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });

        // Form submission handler
        document.querySelector('.contact2d-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! We will contact you within 24 hours to discuss your exterior design project.');
            this.reset();
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.service7t-card, .timeline9k-item, .project5u-card, .review8m-card, .step9l-item, .expertise5v-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Mobile menu toggle (basic implementation)
        function toggleMobileMenu() {
            const menu = document.querySelector('.menu4k-links');
            menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
        }

        // Add mobile menu button for smaller screens
        if (window.innerWidth <= 768) {
            const navContainer = document.querySelector('.nav8x-container');
            const menuButton = document.createElement('button');
            menuButton.innerHTML = '☰';
            menuButton.style.cssText = 'background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; display: block;';
            menuButton.onclick = toggleMobileMenu;
            navContainer.appendChild(menuButton);
        }

        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.nav8x-header');
            if (window.scrollY > 100) {
                navbar.style.background = 'rgba(44, 85, 48, 0.95)';
                navbar.style.backdropFilter = 'blur(10px)';
            } else {
                navbar.style.background = 'linear-gradient(135deg, #2c5530, #4a7c59)';
                navbar.style.backdropFilter = 'none';
            }
        });

        // Counter animation for stats (if needed)
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                element.textContent = Math.floor(current);
                if (current >= target) {
                    element.textContent = target;
                    clearInterval(timer);
                }
            }, 20);
        }

        // Lazy loading for images
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img').forEach(img => {
            imageObserver.observe(img);
        });

        // Add loading animation
        window.addEventListener('load', function() {
            document.body.style.opacity = '1';
            document.body.style.transition = 'opacity 0.5s ease-in-out';
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Set initial body opacity for loading effect
            document.body.style.opacity = '0';
            
            // Add hover effects to cards
            document.querySelectorAll('.service7t-card, .review8m-card, .expertise5v-item').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
    </script>
</body>
</html>

        
