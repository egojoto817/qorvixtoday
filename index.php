<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QorvixToday - Professional Patio Design & Installation Services</title>
    <meta name="description" content="Transform your outdoor space with QorvixToday's expert patio design and installation services. Custom stonework, landscaping, and outdoor living solutions for your home.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .nav-container-qx7 {
            background: #2c3e50;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .nav-wrapper-8k3 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-brand-m9p {
            color: #fff;
            font-size: 1.8rem;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-menu-r4t {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link-b6w {
            color: #fff;
            text-decoration: none;
            cursor: pointer;
            transition: color 0.3s;
        }

        .nav-link-b6w:hover {
            color: #3498db;
        }

        .hero-section-z1x {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=1200&h=600&fit=crop');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 70px;
        }

        .hero-content-f5n {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-j8q {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
        }

        .hero-subtitle-l2v {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.7);
        }

        .cta-button-d9h {
            background: #e74c3c;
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

        .cta-button-d9h:hover {
            background: #c0392b;
        }

        .services-grid-a3y {
            padding: 80px 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title-k7u {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .grid-container-p4s {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .service-card-w8e {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }

        .service-card-w8e:hover {
            transform: translateY(-5px);
        }

        .service-icon-n6r {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .service-title-q9m {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .service-desc-t2x {
            color: #666;
            line-height: 1.6;
        }

        .about-section-h5c {
            background: #f8f9fa;
            padding: 80px 2rem;
        }

        .about-container-v7k {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about-content-u4j {
            padding: 2rem;
        }

        .about-title-i8n {
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
            color: #2c3e50;
        }

        .about-text-o3p {
            color: #666;
            margin-bottom: 1.5rem;
            line-height: 1.7;
        }

        .about-image-s6q {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }

        .history-timeline-x9r {
            padding: 80px 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .timeline-item-c4v {
            display: flex;
            margin-bottom: 3rem;
            align-items: center;
            gap: 2rem;
        }

        .timeline-year-f7b {
            background: #3498db;
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 50px;
            font-weight: bold;
            min-width: 100px;
            text-align: center;
        }

        .timeline-content-g2m {
            flex: 1;
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .timeline-title-l5w {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: #2c3e50;
        }

        .timeline-desc-y8k {
            color: #666;
            line-height: 1.6;
        }

        .reviews-section-e1z {
            background: #34495e;
            color: white;
            padding: 80px 2rem;
        }

        .reviews-container-r9d {
            max-width: 1200px;
            margin: 0 auto;
        }

        .reviews-grid-a7f {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .review-card-m3h {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }

        .review-stars-k6p {
            color: #f39c12;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .review-text-n4q {
            margin-bottom: 1.5rem;
            line-height: 1.6;
            font-style: italic;
        }

        .review-author-t8s {
            font-weight: bold;
            color: #3498db;
        }

        .process-section-b9x {
            padding: 80px 2rem;
            background: #ecf0f1;
        }

        .process-container-v2l {
            max-width: 1200px;
            margin: 0 auto;
        }

        .process-steps-j5y {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .step-card-w7i {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            position: relative;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .step-number-q4u {
            background: #e74c3c;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            margin: 0 auto 1rem;
        }

        .step-title-p8o {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #2c3e50;
        }

        .step-desc-c6a {
            color: #666;
            line-height: 1.6;
        }

        .materials-showcase-h3t {
            padding: 80px 2rem;
        }

        .materials-container-d7n {
            max-width: 1200px;
            margin: 0 auto;
        }

        .materials-grid-f9k {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .material-card-s4r {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .material-card-s4r:hover {
            transform: scale(1.02);
        }

        .material-image-x8v {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .material-info-l2q {
            padding: 1.5rem;
        }

        .material-name-y6w {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: #2c3e50;
        }

        .material-desc-u9e {
            color: #666;
            line-height: 1.5;
        }

        .footer-main-z5t {
            background: #2c3e50;
            color: white;
            padding: 60px 2rem 20px;
        }

        .footer-container-i1m {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section-a8p {
            margin-bottom: 2rem;
        }

        .footer-title-k3x {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: #3498db;
        }

        .footer-text-n7q {
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .contact-info-r4g {
            margin-bottom: 0.5rem;
        }

        .phone-link-w9s {
            color: #3498db;
            text-decoration: none;
        }

        .phone-link-w9s:hover {
            text-decoration: underline;
        }

        .footer-bottom-j6v {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #34495e;
            margin-top: 2rem;
        }

        .legal-links-b2h {
            margin-top: 1rem;
        }

        .legal-link-t5k {
            color: #3498db;
            text-decoration: none;
            margin: 0 1rem;
            cursor: pointer;
        }

        .legal-link-t5k:hover {
            text-decoration: underline;
        }

        .modal-overlay-p9x {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-q7c {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal-header-v4n {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            border-bottom: 1px solid #eee;
            padding-bottom: 1rem;
        }

        .modal-title-u8j {
            font-size: 1.5rem;
            color: #2c3e50;
        }

        .close-btn-f3s {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #666;
        }

        .modal-body-h6r {
            line-height: 1.6;
            color: #333;
        }

        .modal-body-h6r h3 {
            margin: 1.5rem 0 0.5rem;
            color: #2c3e50;
        }

        .modal-body-h6r p {
            margin-bottom: 1rem;
        }

        @media (max-width: 768px) {
            .nav-menu-r4t {
                display: none;
            }
            
            .hero-title-j8q {
                font-size: 2.5rem;
            }
            
            .about-container-v7k {
                grid-template-columns: 1fr;
            }
            
            .timeline-item-c4v {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <nav class="nav-container-qx7">
        <div class="nav-wrapper-8k3">
            <a href="#" class="logo-brand-m9p">QorvixToday</a>
            <ul class="nav-menu-r4t">
                <li><a href="#services" class="nav-link-b6w">Services</a></li>
                <li><a href="#about" class="nav-link-b6w">About</a></li>
                <li><a href="#history" class="nav-link-b6w">History</a></li>
                <li><a href="#process" class="nav-link-b6w">Process</a></li>
                <li><a href="#materials" class="nav-link-b6w">Materials</a></li>
                <li><a href="#reviews" class="nav-link-b6w">Reviews</a></li>
                <li><a href="#contact" class="nav-link-b6w">Contact</a></li>
            </ul>
        </div>
    </nav>

    <section class="hero-section-z1x">
        <div class="hero-content-f5n">
            <h1 class="hero-title-j8q">Transform Your Outdoor Space</h1>
            <p class="hero-subtitle-l2v">Expert patio design and installation services that bring your vision to life with quality craftsmanship and attention to detail</p>
            <a href="#contact" class="cta-button-d9h">Get Free Consultation</a>
        </div>
    </section>

    <section id="services" class="services-grid-a3y">
        <h2 class="section-title-k7u">Our Services</h2>
        <div class="grid-container-p4s">
            <div class="service-card-w8e">
                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=200&fit=crop" alt="Stone Patio Installation" class="service-icon-n6r">
                <h3 class="service-title-q9m">Stone Patio Installation</h3>
                <p class="service-desc-t2x">Custom stone patios crafted with natural materials including flagstone, slate, and granite. Each installation is tailored to complement your home's architecture and landscape.</p>
            </div>
            <div class="service-card-w8e">
                <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=200&fit=crop" alt="Brick Patio Design" class="service-icon-n6r">
                <h3 class="service-title-q9m">Brick Patio Design</h3>
                <p class="service-desc-t2x">Traditional and contemporary brick patio designs using various laying patterns. We source quality bricks that withstand weather conditions while maintaining their beauty.</p>
            </div>
            <div class="service-card-w8e">
                <img src="https://images.unsplash.com/photo-1600585152220-90363fe7e115?w=400&h=200&fit=crop" alt="Concrete Patio Solutions" class="service-icon-n6r">
                <h3 class="service-title-q9m">Concrete Patio Solutions</h3>
                <p class="service-desc-t2x">Decorative concrete patios with stamped patterns, exposed aggregate, and colored finishes. Durable and versatile options for modern outdoor living spaces.</p>
            </div>
            <div class="service-card-w8e">
                <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=400&h=200&fit=crop" alt="Paver Installation" class="service-icon-n6r">
                <h3 class="service-title-q9m">Paver Installation</h3>
                <p class="service-desc-t2x">Interlocking paver systems in various materials and colors. Perfect for creating defined patterns and easy maintenance with individual paver replacement capability.</p>
            </div>
            <div class="service-card-w8e">
                <img src="https://images.unsplash.com/photo-1600298881974-6be191ceeda1?w=400&h=200&fit=crop" alt="Outdoor Kitchen Integration" class="service-icon-n6r">
                <h3 class="service-title-q9m">Outdoor Kitchen Integration</h3>
                <p class="service-desc-t2x">Complete outdoor kitchen and dining area integration with your patio design. Including built-in grills, countertops, and seating areas for entertaining.</p>
            </div>
            <div class="service-card-w8e">
                <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=400&h=200&fit=crop" alt="Landscape Integration" class="service-icon-n6r">
                <h3 class="service-title-q9m">Landscape Integration</h3>
                <p class="service-desc-t2x">Seamless integration of your patio with existing landscaping, including garden borders, retaining walls, and drainage solutions for optimal functionality.</p>
            </div>
        </div>
    </section>

    <section id="about" class="about-section-h5c">
        <div class="about-container-v7k">
            <div class="about-content-u4j">
                <h2 class="about-title-i8n">About QorvixToday</h2>
                <p class="about-text-o3p">QorvixToday has been transforming outdoor spaces across the region for over two decades. Our team of skilled craftsmen and designers specializes in creating functional and beautiful patio installations that enhance your home's value and your family's lifestyle.</p>
                <p class="about-text-o3p">We believe that every outdoor space has potential. Whether you're looking to create an intimate gathering spot or an expansive entertainment area, our expertise in materials, design, and construction ensures your project exceeds expectations.</p>
                <p class="about-text-o3p">Our commitment to quality workmanship and customer satisfaction has made us a trusted name in patio design and installation. We work closely with each client to understand their vision and bring it to life with precision and care.</p>
            </div>
            <img src="https://images.unsplash.com/photo-1600298881974-6be191ceeda1?w=600&h=400&fit=crop" alt="QorvixToday team working on patio" class="about-image-s6q">
        </div>
    </section>

    <section id="history" class="history-timeline-x9r">
        <h2 class="section-title-k7u">Our Journey</h2>
        <div class="timeline-item-c4v">
            <div class="timeline-year-f7b">2001</div>
            <div class="timeline-content-g2m">
                <h3 class="timeline-title-l5w">Company Founded</h3>
                <p class="timeline-desc-y8k">QorvixToday was established by master craftsman Robert Chen with a vision to bring exceptional patio design to residential properties. Started with a small team of three dedicated professionals.</p>
            </div>
        </div>
        <div class="timeline-item-c4v">
            <div class="timeline-year-f7b">2005</div>
            <div class="timeline-content-g2m">
                <h3 class="timeline-title-l5w">First Major Commercial Project</h3>
                <p class="timeline-desc-y8k">Completed our first large-scale commercial patio installation for Riverside Shopping Center, establishing our reputation for handling complex projects with multiple design elements.</p>
            </div>
        </div>
        <div class="timeline-item-c4v">
            <div class="timeline-year-f7b">2010</div>
            <div class="timeline-content-g2m">
                <h3 class="timeline-title-l5w">Expansion and Innovation</h3>
                <p class="timeline-desc-y8k">Expanded operations to include decorative concrete services and introduced eco-friendly paving solutions. Team grew to 15 specialists covering design, installation, and project management.</p>
            </div>
        </div>
        <div class="timeline-item-c4v">
            <div class="timeline-year-f7b">2015</div>
            <div class="timeline-content-g2m">
                <h3 class="timeline-title-l5w">Award Recognition</h3>
                <p class="timeline-desc-y8k">Received the Regional Excellence in Outdoor Design Award and became certified installers for multiple paver and stone manufacturers, ensuring access to the finest materials.</p>
            </div>
        </div>
        <div class="timeline-item-c4v">
            <div class="timeline-year-f7b">2020</div>
            <div class="timeline-content-g2m">
                <h3 class="timeline-title-l5w">Digital Innovation</h3>
                <p class="timeline-desc-y8k">Launched 3D design visualization services, allowing clients to see their patio projects before construction begins. Implemented sustainable practices across all installations.</p>
            </div>
        </div>
    </section>

    <section id="process" class="process-section-b9x">
        <div class="process-container-v2l">
            <h2 class="section-title-k7u">Our Process</h2>
            <div class="process-steps-j5y">
                <div class="step-card-w7i">
                    <div class="step-number-q4u">1</div>
                    <h3 class="step-title-p8o">Initial Consultation</h3>
                    <p class="step-desc-c6a">We visit your property to assess the space, discuss your vision, and understand your specific needs and budget requirements for the project.</p>
                </div>
                <div class="step-card-w7i">
                    <div class="step-number-q4u">2</div>
                    <h3 class="step-title-p8o">Design Development</h3>
                    <p class="step-desc-c6a">Our design team creates detailed plans and 3D visualizations, incorporating your preferences with our expertise in materials and construction techniques.</p>
                </div>
                <div class="step-card-w7i">
                    <div class="step-number-q4u">3</div>
                    <h3 class="step-title-p8o">Material Selection</h3>
                    <p class="step-desc-c6a">Together we choose the perfect materials from our extensive selection of stones, pavers, and concrete options that match your style and budget.</p>
                </div>
                <div class="step-card-w7i">
                    <div class="step-number-q4u">4</div>
                    <h3 class="step-title-p8o">Site Preparation</h3>
                    <p class="step-desc-c6a">Professional excavation and ground preparation ensure proper drainage and a stable foundation for your patio that will last for decades.</p>
                </div>
                <div class="step-card-w7i">
                    <div class="step-number-q4u">5</div>
                    <h3 class="step-title-p8o">Installation</h3>
                    <p class="step-desc-c6a">Our skilled craftsmen execute the installation with precision, maintaining quality standards and keeping you informed throughout the construction process.</p>
                </div>
                <div class="step-card-w7i">
                    <div class="step-number-q4u">6</div>
                    <h3 class="step-title-p8o">Final Inspection</h3>
                    <p class="step-desc-c6a">Comprehensive quality check and walkthrough with you to ensure every detail meets our standards and your expectations before project completion.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="materials" class="materials-showcase-h3t">
        <div class="materials-container-d7n">
            <h2 class="section-title-k7u">Quality Materials</h2>
            <div class="materials-grid-f9k">
                <div class="material-card-s4r">
                    <img src="https://images.unsplash.com/photo-1600607687644-c7171b42498b?w=400&h=200&fit=crop" alt="Natural Flagstone" class="material-image-x8v">
                    <div class="material-info-l2q">
                        <h3 class="material-name-y6w">Natural Flagstone</h3>
                        <p class="material-desc-u9e">Durable sedimentary rock with natural slip-resistant surface. Available in various colors and thicknesses for unique patio designs.</p>
                    </div>
                </div>
                <div class="material-card-s4r">
                    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=400&h=200&fit=crop" alt="Interlocking Pavers" class="material-image-x8v">
                    <div class="material-info-l2q">
                        <h3 class="material-name-y6w">Interlocking Pavers</h3>
                        <p class="material-desc-u9e">Precision-manufactured concrete pavers that create strong, flexible surfaces. Easy maintenance and repair with individual unit replacement.</p>
                    </div>
                </div>
                <div class="material-card-s4r">
                    <img src="https://images.unsplash.com/photo-1600585152220-90363fe7e115?w=400&h=200&fit=crop" alt="Stamped Concrete" class="material-image-x8v">
                    <div class="material-info-l2q">
                        <h3 class="material-name-y6w">Stamped Concrete</h3>
                        <p class="material-desc-u9e">Decorative concrete with textured patterns mimicking natural stone, brick, or tile. Cost-effective solution with endless design possibilities.</p>
                    </div>
                </div>
                <div class="material-card-s4r">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=200&fit=crop" alt="Natural Stone Slabs" class="material-image-x8v">
                    <div class="material-info-l2q">
                        <h3 class="material-name-y6w">Natural Stone Slabs</h3>
                        <p class="material-desc-u9e">Large format natural stone pieces including granite, limestone, and sandstone. Creates elegant, seamless surfaces with minimal joints.</p>
                    </div>
                </div>
                <div class="material-card-s4r">
                    <img src="https://images.unsplash.com/photo-1600298881974-6be191ceeda1?w=400&h=200&fit=crop" alt="Clay Brick" class="material-image-x8v">
                    <div class="material-info-l2q">
                        <h3 class="material-name-y6w">Clay Brick</h3>
                        <p class="material-desc-u9e">Traditional fired clay bricks in various colors and textures. Timeless appeal with excellent durability and weather resistance.</p>
                    </div>
                </div>
                <div class="material-card-s4r">
                    <img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=400&h=200&fit=crop" alt="Permeable Pavers" class="material-image-x8v">
                    <div class="material-info-l2q">
                        <h3 class="material-name-y6w">Permeable Pavers</h3>
                        <p class="material-desc-u9e">Eco-friendly paving solution that allows water infiltration, reducing runoff and supporting sustainable landscaping practices.</p>
</div>
</div>
</div>
</div>
</section>
<section id="reviews" class="reviews-section-e1z">
    <div class="reviews-container-r9d">
        <h2 class="section-title-k7u" style="color: white;">Client Reviews</h2>
        <div class="reviews-grid-a7f">
            <div class="review-card-m3h">
                <div class="review-stars-k6p">★★★★★</div>
                <p class="review-text-n4q">"QorvixToday transformed our backyard into an amazing outdoor living space. The flagstone patio they installed is absolutely beautiful and has become our favorite spot for family gatherings. Professional work from start to finish."</p>
                <div class="review-author-t8s">- Sarah Mitchell</div>
            </div>
            <div class="review-card-m3h">
                <div class="review-stars-k6p">★★★★★</div>
                <p class="review-text-n4q">"Excellent craftsmanship and attention to detail. The team was punctual, clean, and respectful of our property. Our new brick patio exceeded our expectations and the drainage system works perfectly even in heavy rain."</p>
                <div class="review-author-t8s">- Michael Rodriguez</div>
            </div>
            <div class="review-card-m3h">
                <div class="review-stars-k6p">★★★★★</div>
                <p class="review-text-n4q">"From design to completion, QorvixToday delivered exceptional service. The 3D visualization helped us make the right material choices, and the final result is exactly what we envisioned. Highly recommend their services."</p>
                <div class="review-author-t8s">- Jennifer Thompson</div>
            </div>
            <div class="review-card-m3h">
                <div class="review-stars-k6p">★★★★★</div>
                <p class="review-text-n4q">"Outstanding work on our stamped concrete patio. The pattern and color blend perfectly with our home's exterior. The project was completed on time and within budget. Very satisfied with the quality and professionalism."</p>
                <div class="review-author-t8s">- David Park</div>
            </div>
            <div class="review-card-m3h">
                <div class="review-stars-k6p">★★★★★</div>
                <p class="review-text-n4q">"QorvixToday created a stunning paver patio with integrated seating walls. The design process was collaborative and the installation team was skilled and efficient. Our outdoor space is now the envy of the neighborhood."</p>
                <div class="review-author-t8s">- Lisa Chen</div>
            </div>
            <div class="review-card-m3h">
                <div class="review-stars-k6p">★★★★★</div>
                <p class="review-text-n4q">"Professional, reliable, and talented team. They handled our complex multi-level patio project with expertise. The natural stone work is beautiful and the craftsmanship is evident in every detail. Worth every penny."</p>
                <div class="review-author-t8s">- Robert Johnson</div>
            </div>
        </div>
    </div>
</section>

<footer id="contact" class="footer-main-z5t">
    <div class="footer-container-i1m">
        <div class="footer-section-a8p">
            <h3 class="footer-title-k3x">QorvixToday</h3>
            <p class="footer-text-n7q">Your trusted partner for exceptional patio design and installation services. Creating beautiful outdoor spaces that enhance your home and lifestyle.</p>
            <p class="footer-text-n7q">Licensed, insured, and committed to quality craftsmanship that stands the test of time.</p>
        </div>
        <div class="footer-section-a8p">
            <h3 class="footer-title-k3x">Contact Information</h3>
            <div class="contact-info-r4g">
                <strong>Phone:</strong> <a href="tel:+15551234567" class="phone-link-w9s">(555) 123-4567</a>
            </div>
            <div class="contact-info-r4g">
                <strong>Email:</strong> info@qorvixtoday.com
            </div>
            <div class="contact-info-r4g">
                <strong>Address:</strong> 2847 Oakwood Drive, Springfield, IL 62701
            </div>
            <div class="contact-info-r4g">
                <strong>Business Hours:</strong> Mon-Fri 7:00 AM - 6:00 PM, Sat 8:00 AM - 4:00 PM
            </div>
        </div>
        <div class="footer-section-a8p">
            <h3 class="footer-title-k3x">Service Areas</h3>
            <p class="footer-text-n7q">We proudly serve Springfield and surrounding communities including:</p>
            <p class="footer-text-n7q">• Chatham • Sherman • Rochester • Riverton • Pleasant Plains • New Berlin • Auburn • Pawnee</p>
            <p class="footer-text-n7q">Contact us to confirm service availability in your area.</p>
        </div>
        <div class="footer-section-a8p">
            <h3 class="footer-title-k3x">Why Choose Us</h3>
            <p class="footer-text-n7q">✓ Over 20 years of experience</p>
            <p class="footer-text-n7q">✓ Licensed and fully insured</p>
            <p class="footer-text-n7q">✓ Quality materials and craftsmanship</p>
            <p class="footer-text-n7q">✓ Free consultations and estimates</p>
            <p class="footer-text-n7q">✓ Satisfaction guarantee</p>
        </div>
    </div>
    <div class="footer-bottom-j6v">
        <p>© 2024 QorvixToday. All rights reserved.</p>
        <div class="legal-links-b2h">
            <span class="legal-link-t5k" onclick="openModal('privacy')">Privacy Policy</span>
            <span class="legal-link-t5k" onclick="openModal('terms')">Terms of Service</span>
        </div>
    </div>
</footer>

<!-- Privacy Policy Modal -->
<div id="privacyModal" class="modal-overlay-p9x">
    <div class="modal-content-q7c">
        <div class="modal-header-v4n">
            <h2 class="modal-title-u8j">Privacy Policy</h2>
            <button class="close-btn-f3s" onclick="closeModal('privacy')">×</button>
        </div>
        <div class="modal-body-h6r">
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>QorvixToday collects information you provide directly to us, such as when you request a consultation, contact us for services, or communicate with us. This may include your name, email address, phone number, property address, and project details.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to:</p>
            <p>• Provide patio design and installation services</p>
            <p>• Communicate with you about your project</p>
            <p>• Send you updates about our services</p>
            <p>• Improve our website and services</p>
            <p>• Comply with legal obligations</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent, except as described in this policy. We may share information with trusted service providers who assist us in operating our business, conducting our website, or servicing you.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
            
            <h3>Cookies and Tracking</h3>
            <p>Our website may use cookies to enhance your experience. You can choose to disable cookies through your browser settings, though this may affect website functionality.</p>
            
            <h3>Your Rights</h3>
            <p>You have the right to access, update, or delete your personal information. You may also opt out of receiving promotional communications from us at any time.</p>
            
            <h3>Contact Us</h3>
            <p>If you have questions about this Privacy Policy, please contact us at info@qorvixtoday.com or (555) 123-4567.</p>
            
            <h3>Changes to This Policy</h3>
            <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new policy on this page with an updated effective date.</p>
        </div>
    </div>
</div>

<!-- Terms of Service Modal -->
<div id="termsModal" class="modal-overlay-p9x">
    <div class="modal-content-q7c">
        <div class="modal-header-v4n">
            <h2 class="modal-title-u8j">Terms of Service</h2>
            <button class="close-btn-f3s" onclick="closeModal('terms')">×</button>
        </div>
        <div class="modal-body-h6r">
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using QorvixToday's website and services, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by the above, please do not use this service.</p>
            
            <h3>Services Description</h3>
            <p>QorvixToday provides patio design, installation, and related outdoor construction services. All services are subject to availability and our capacity to perform the work safely and professionally.</p>
            
            <h3>Estimates and Contracts</h3>
            <p>All estimates provided are approximate and subject to change based on site conditions, material availability, and project scope modifications. Final pricing will be confirmed in a written contract before work begins.</p>
            
            <h3>Payment Terms</h3>
            <p>Payment terms will be specified in individual project contracts. Generally, we require a deposit to begin work with progress payments and final payment upon completion. We accept cash, check, and major credit cards.</p>
            
            <h3>Warranties and Guarantees</h3>
            <p>We provide warranties on our workmanship as specified in individual contracts. Material warranties are provided by manufacturers. We guarantee our work against defects in craftsmanship for a period specified in your contract.</p>
            
            <h3>Limitation of Liability</h3>
            <p>QorvixToday's liability is limited to the contract value of services provided. We are not responsible for indirect, consequential, or incidental damages. Our liability does not extend beyond the repair or replacement of defective work.</p>
            
            <h3>Property Access and Conditions</h3>
            <p>Client must provide reasonable access to work areas and disclose any known hazardous conditions. We reserve the right to stop work if unsafe conditions are discovered that were not disclosed during the initial assessment.</p>
            
            <h3>Permits and Regulations</h3>
            <p>Client is responsible for obtaining necessary permits unless otherwise specified in the contract. All work will be performed in accordance with local building codes and regulations.</p>
            
            <h3>Changes and Modifications</h3>
            <p>Any changes to the original scope of work must be agreed upon in writing and may affect the final cost and completion timeline.</p>
            
            <h3>Cancellation Policy</h3>
            <p>Cancellation terms will be specified in individual contracts. Generally, cancellations must be made in writing, and cancellation fees may apply depending on project stage and materials ordered.</p>
            
            <h3>Dispute Resolution</h3>
            <p>Any disputes arising from our services will be resolved through binding arbitration in accordance with the rules of the American Arbitration Association.</p>
            
            <h3>Contact Information</h3>
            <p>For questions regarding these terms, contact us at info@qorvixtoday.com or (555) 123-4567.</p>
        </div>
    </div>
</div>

<script>
    // Smooth scrolling for navigation links
    document.querySelectorAll('.nav-link-b6w').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId.startsWith('#')) {
                const targetSection = document.querySelector(targetId);
                if (targetSection) {
                    targetSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });

    // CTA button smooth scroll
    document.querySelector('.cta-button-d9h').addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelector('#contact').scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    });

    // Modal functions
    function openModal(type) {
        const modal = type === 'privacy' ? 
            document.getElementById('privacyModal') : 
            document.getElementById('termsModal');
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }

    function closeModal(type) {
        const modal = type === 'privacy' ? 
            document.getElementById('privacyModal') : 
            document.getElementById('termsModal');
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Close modal when clicking outside
    document.querySelectorAll('.modal-overlay-p9x').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay-p9x').forEach(modal => {
                modal.style.display = 'none';
            });
            document.body.style.overflow = 'auto';
        }
    });

    // Add scroll effect to navigation
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('.nav-container-qx7');
        if (window.scrollY > 100) {
            nav.style.background = 'rgba(44, 62, 80, 0.95)';
            nav.style.backdropFilter = 'blur(10px)';
        } else {
            nav.style.background = '#2c3e50';
            nav.style.backdropFilter = 'none';
        }
    });

    // Animate service cards on scroll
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

    // Apply animation to cards
    document.querySelectorAll('.service-card-w8e, .step-card-w7i, .material-card-s4r, .review-card-m3h').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });

    // Phone number click tracking (for analytics)
    document.querySelector('.phone-link-w9s').addEventListener('click', function() {
        // Analytics tracking code would go here
        console.log('Phone number clicked');
    });

    // Form submission handling (if forms are added later)
    function handleFormSubmission(formData) {
        // This function can be expanded when contact forms are added
        console.log('Form submitted:', formData);
    }

    // Add loading animation for images
    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('load', function() {
            this.style.opacity = '1';
        });
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.3s ease';
    });

    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
        // Set initial image opacity
        setTimeout(() => {
            document.querySelectorAll('img').forEach(img => {
                if (img.complete) {
                    img.style.opacity = '1';
                }
            });
        }, 100);
    });
</script>
</body> 
</html> 
