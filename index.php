
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SANO TECH SOLUTION - Electronics, CCTV, computers, online services, printing and professional technology solutions in Rwanda.">
    <title>SANO TECH SOLUTION | Innovative Solutions</title>

    <style>
        :root {
            --navy: #102b50;
            --blue: #1769aa;
            --orange: #ff9f1c;
            --light: #f4f7fb;
            --white: #ffffff;
            --dark: #172334;
            --muted: #68788b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--white);
            color: var(--dark);
            line-height: 1.6;
        }

        a { text-decoration: none; color: inherit; }

        .topbar {
            background: var(--navy);
            color: white;
            padding: 9px 6%;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 12px;
        }

        .header {
            padding: 17px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            background: white;
        }

        .logo {
            font-size: 22px;
            font-weight: 900;
            color: var(--navy);
            line-height: 1.1;
            white-space: nowrap;
        }

        .logo span { color: var(--orange); }

        .logo small {
            display: block;
            font-size: 9px;
            letter-spacing: 3px;
            color: var(--muted);
            margin-top: 5px;
        }

        .search {
            flex: 1;
            max-width: 510px;
            display: flex;
            border: 1px solid #dce3ed;
            border-radius: 7px;
            overflow: hidden;
        }

        .search input {
            flex: 1;
            min-width: 0;
            padding: 13px;
            border: 0;
            outline: 0;
            font-size: 14px;
        }

        .search button {
            background: var(--orange);
            border: 0;
            padding: 0 22px;
            cursor: pointer;
            font-weight: bold;
        }

        .header-contact {
            color: var(--navy);
            font-size: 13px;
            font-weight: bold;
        }

        nav {
            background: var(--navy);
            padding: 0 6%;
            display: flex;
            align-items: center;
            gap: 27px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            font-size: 12px;
            font-weight: bold;
            padding: 16px 0;
        }

        nav a:hover { color: var(--orange); }

        .hero {
            background:
                linear-gradient(90deg, rgba(9,30,58,.97), rgba(12,55,95,.78)),
                url('https://images.unsplash.com/photo-1518770660439-4636190af475?w=1800') center/cover;
            color: white;
            padding: 85px 7%;
            min-height: 430px;
            display: flex;
            align-items: center;
        }

        .hero-content { max-width: 650px; }

        .eyebrow {
            color: var(--orange);
            font-size: 12px;
            letter-spacing: 3px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .hero h1 {
            font-size: clamp(34px, 5vw, 57px);
            line-height: 1.12;
            margin: 18px 0;
        }

        .hero p {
            color: #dce8f5;
            max-width: 570px;
            font-size: 16px;
        }

        .btn {
            display: inline-block;
            padding: 13px 22px;
            border-radius: 5px;
            font-weight: bold;
            margin: 25px 10px 0 0;
            font-size: 13px;
        }

        .btn-orange { background: var(--orange); color: #18283a; }
        .btn-outline { border: 1px solid white; color: white; }

        .section {
            padding: 65px 6%;
        }

        .section-light { background: var(--light); }

        .section-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .section-heading span {
            color: var(--blue);
            text-transform: uppercase;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            font-size: 30px;
            color: var(--navy);
            margin: 7px 0;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 19px;
        }

        .category {
            background: white;
            border: 1px solid #e8edf3;
            border-radius: 9px;
            padding: 25px 18px;
            transition: .25s;
        }

        .category:hover {
            transform: translateY(-5px);
            border-color: var(--orange);
            box-shadow: 0 10px 25px #102b5012;
        }

        .category-icon {
            width: 48px;
            height: 48px;
            background: #edf4fc;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 25px;
            margin-bottom: 15px;
        }

        .category h3 { color: var(--navy); font-size: 15px; }
        .category p { color: var(--muted); font-size: 12px; margin-top: 6px; }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .service {
            background: white;
            padding: 27px;
            border-radius: 9px;
            border: 1px solid #e8edf3;
        }

        .service .symbol { font-size: 29px; }
        .service h3 { color: var(--navy); margin: 12px 0 7px; }
        .service p { color: var(--muted); font-size: 13px; }
        .service a {
            display: inline-block;
            margin-top: 15px;
            color: var(--blue);
            font-size: 12px;
            font-weight: bold;
        }

        .banner {
            margin: 0 6%;
            background: var(--navy);
            color: white;
            border-radius: 12px;
            padding: 38px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .banner h2 { font-size: 25px; }
        .banner p { color: #d5e2f0; font-size: 13px; margin-top: 7px; }

        .why-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            text-align: center;
        }

        .why-item {
            padding: 20px;
        }

        .why-item strong {
            display: block;
            color: var(--navy);
            margin: 10px 0 5px;
        }

        .why-item p { font-size: 12px; color: var(--muted); }

        footer {
            margin-top: 65px;
            background: #0b1d35;
            color: white;
            padding: 50px 6% 20px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 35px;
        }

        footer h3 { margin-bottom: 15px; font-size: 15px; }
        footer p, footer a {
            display: block;
            color: #bdcbdc;
            font-size: 12px;
            margin: 8px 0;
        }

        .copyright {
            border-top: 1px solid #ffffff20;
            margin-top: 35px;
            padding-top: 18px;
            color: #bdcbdc;
            text-align: center;
            font-size: 11px;
        }

        .whatsapp {
            position: fixed;
            right: 22px;
            bottom: 22px;
            background: #20b85a;
            color: white;
            border-radius: 50px;
            padding: 14px 20px;
            font-size: 13px;
            font-weight: bold;
            box-shadow: 0 5px 20px #0003;
            z-index: 10;
        }

        @media(max-width: 900px) {
            .grid, .why-grid { grid-template-columns: repeat(2, 1fr); }
            .service-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: repeat(2, 1fr); }
            .header-contact { display: none; }
        }

        @media(max-width: 600px) {
            .header { flex-wrap: wrap; }
            .search { order: 3; flex-basis: 100%; max-width: none; }
            nav { gap: 17px; }
            nav a { padding: 12px 0; font-size: 11px; }
            .hero { padding: 65px 7%; }
            .hero h1 { font-size: 36px; }
            .grid, .service-grid, .why-grid { grid-template-columns: 1fr 1fr; gap: 11px; }
            .category { padding: 17px 12px; }
            .section { padding: 48px 5%; }
            .section-heading h2 { font-size: 25px; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 20px; }
            .banner { padding: 25px; }
        }

        @media(max-width: 380px) {
            .grid, .service-grid, .why-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<div class="topbar">
    <span>Welcome to SANO TECH SOLUTION</span>
    <span>Professional Technology & Digital Services | Rwanda</span>
</div>

<header class="header">
    <a href="index.php" class="logo">
        SANO<span>TECH</span>
        <small>TECHNOLOGY & SOLUTIONS</small>
    </a>

    <form class="search" action="shop.php" method="GET">
        <input type="search" name="q" placeholder="Search products and services...">
        <button type="submit">SEARCH</button>
    </form>

    <div class="header-contact">
        Call / WhatsApp<br>
        0780 985 577
    </div>
</header>

<nav>
    <a href="index.php">HOME</a>
    <a href="shop.php">SHOP</a>
    <a href="#online">ONLINE SERVICES</a>
    <a href="#technology">TECH SERVICES</a>
    <a href="#printing">PRINT CENTER</a>
    <a href="#about">ABOUT US</a>
    <a href="#contact">CONTACT</a>
</nav>

<section class="hero">
    <div class="hero-content">
        <div class="eyebrow">Technology • Digital • Innovation</div>
        <h1>Everything Tech.<br>Everything Services.</h1>
        <p>
            Discover quality technology products, professional installations,
            online assistance and digital services — all in one place.
        </p>
        <a href="shop.php" class="btn btn-orange">EXPLORE OUR SHOP →</a>
        <a href="#online" class="btn btn-outline">OUR SERVICES</a>
    </div>
</section>

<section class="section section-light" id="shop">
    <div class="section-heading">
        <span>Explore Our Store</span>
        <h2>Shop by Category</h2>
        <p>Technology products and essential supplies for your home and business.</p>
    </div>

    <div class="grid">
        <a href="shop.php?category=cctv" class="category">
            <div class="category-icon">📹</div>
            <h3>CCTV & Security</h3>
            <p>Cameras, DVR, NVR, alarms and access control.</p>
        </a>

        <a href="shop.php?category=computers" class="category">
            <div class="category-icon">💻</div>
            <h3>Computers & IT</h3>
            <p>Laptops, desktops, printers and accessories.</p>
        </a>

        <a href="shop.php?category=networking" class="category">
            <div class="category-icon">🌐</div>
            <h3>Networking</h3>
            <p>Routers, switches, cables and Wi-Fi equipment.</p>
        </a>

        <a href="shop.php?category=electrical" class="category">
            <div class="category-icon">⚡</div>
            <h3>Electrical</h3>
            <p>Wires, sockets, breakers and lighting.</p>
        </a>

        <a href="shop.php?category=school" class="category">
            <div class="category-icon">📚</div>
            <h3>School Supplies</h3>
            <p>Books, notebooks, pens and school equipment.</p>
        </a>

        <a href="shop.php?category=office" class="category">
            <div class="category-icon">📁</div>
            <h3>Office Supplies</h3>
            <p>Paper, toner, files and office equipment.</p>
        </a>

        <a href="shop.php?category=phones" class="category">
            <div class="category-icon">📱</div>
            <h3>Phones & Accessories</h3>
            <p>Mobile phones, chargers and earphones.</p>
        </a>

        <a href="shop.php?category=printing" class="category">
            <div class="category-icon">🖨️</div>
            <h3>Printing & Photo</h3>
            <p>Printing equipment and photo services.</p>
        </a>
    </div>
</section>

<section class="section" id="online">
    <div class="section-heading">
        <span>Digital Assistance</span>
        <h2>Our Online Services</h2>
        <p>We help customers access online services and complete digital applications.</p>
    </div>

    <div class="service-grid">
        <div class="service">
            <div class="symbol">🌍</div>
            <h3>Irembo Assistance</h3>
            <p>Assistance with applications and services available through Irembo.</p>
            <a href="#contact">REQUEST SERVICE →</a>
        </div>

        <div class="service">
            <div class="symbol">🏢</div>
            <h3>RDB Services</h3>
            <p>Support with RDB-related business services and online processes.</p>
            <a href="#contact">REQUEST SERVICE →</a>
        </div>

        <div class="service">
            <div class="symbol">📸</div>
            <h3>Passport & Visa Photos</h3>
            <p>Professional passport and visa photo taking, editing and printing.</p>
            <a href="#contact">REQUEST SERVICE →</a>
        </div>

        <div class="service">
            <div class="symbol">📝</div>
            <h3>Online Applications</h3>
            <p>Help with online forms, registrations and application submissions.</p>
            <a href="#contact">REQUEST SERVICE →</a>
        </div>

        <div class="service">
            <div class="symbol">📄</div>
            <h3>CV & Job Applications</h3>
            <p>CV preparation, document formatting and job application assistance.</p>
            <a href="#contact">REQUEST SERVICE →</a>
        </div>

        <div class="service">
            <div class="symbol">📧</div>
            <h3>Digital Document Services</h3>
            <p>Typing, PDF editing, conversion, scanning and email assistance.</p>
            <a href="#contact">REQUEST SERVICE →</a>
        </div>
    </div>
</section>

<section class="section section-light" id="technology">
    <div class="section-heading">
        <span>Professional Solutions</span>
        <h2>Technology Services</h2>
        <p>Reliable technology support for homes, offices and businesses.</p>
    </div>

    <div class="grid">
        <div class="category">
            <div class="category-icon">📹</div>
            <h3>CCTV Installation</h3>
            <p>Security camera installation, configuration and maintenance.</p>
        </div>

        <div class="category">
            <div class="category-icon">🛠️</div>
            <h3>Computer Repair</h3>
            <p>Computer maintenance, troubleshooting and software installation.</p>
        </div>

        <div class="category">
            <div class="category-icon">🔌</div>
            <h3>Electrical Installation</h3>
            <p>Professional electrical wiring and equipment installation.</p>
        </div>

        <div class="category">
            <div class="category-icon">📡</div>
            <h3>Networking Solutions</h3>
            <p>Network setup, Wi-Fi installation and structured cabling.</p>
        </div>
    </div>
</section>

<section class="section" id="printing">
    <div class="banner">
        <div>
            <h2>Your Printing & Document Center</h2>
            <p>Printing, photocopying, scanning, passport photos and document preparation.</p>
        </div>
        <a href="#contact" class="btn btn-orange">CONTACT US →</a>
    </div>
</section>

<section class="section" id="about">
    <div class="section-heading">
        <span>Why Choose Us</span>
        <h2>Solutions You Can Trust</h2>
        <p>We bring products, expertise and customer support together.</p>
    </div>

    <div class="why-grid">
        <div class="why-item">
            <div class="category-icon" style="margin:auto">✓</div>
            <strong>Quality Products</strong>
            <p>Technology products for different needs.</p>
        </div>
        <div class="why-item">
            <div class="category-icon" style="margin:auto">🛠️</div>
            <strong>Expert Support</strong>
            <p>Professional technical assistance.</p>
        </div>
        <div class="why-item">
            <div class="category-icon" style="margin:auto">⚡</div>
            <strong>Convenient Services</strong>
            <p>Shop and request services in one place.</p>
        </div>
        <div class="why-item">
            <div class="category-icon" style="margin:auto">🤝</div>
            <strong>Customer Care</strong>
            <p>Support focused on your needs.</p>
        </div>
    </div>
</section>

<footer id="contact">
    <div class="footer-grid">
        <div>
            <h3>SANO TECH SOLUTION</h3>
            <p>Innovative Solutions, Better Tomorrow.</p>
            <p>Your partner for technology products, online assistance and professional technical services.</p>
        </div>

        <div>
            <h3>Quick Links</h3>
            <a href="index.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="#online">Online Services</a>
            <a href="#technology">Technology Services</a>
        </div>

        <div>
            <h3>Our Services</h3>
            <a href="#printing">Printing & Photo</a>
            <a href="#online">Irembo Assistance</a>
            <a href="#online">RDB Assistance</a>
            <a href="#technology">CCTV Installation</a>
        </div>

        <div>
            <h3>Contact Us</h3>
            <a href="tel:+250780985577">0780 985 577</a>
            <a href="mailto:sanotech250@gmail.com">sanotech250@gmail.com</a>
            <p>Rwanda</p>
        </div>
    </div>

    <div class="copyright">
        © 2026 SANO TECH SOLUTION. All Rights Reserved.
    </div>
</footer>

<a class="whatsapp" href="https://wa.me/250780985577" target="_blank" rel="noopener">
    WhatsApp Us
</a>

</body>
</html>

