<?php
require_once 'config.php';

// Fetch all services from database
$stmt = $pdo->query("SELECT * FROM services ORDER BY id ASC");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If no services exist, show message
if (empty($services)) {
    // Optional: Insert default services if none exist
    $defaultServices = [
        ['name' => 'General Consultation', 'bio' => 'Expert diagnosis & treatment plans for all ages.', 'icon' => 'fas fa-stethoscope', 
         'description' => 'General Consultation is the foundation of quality healthcare...'],
        ['name' => 'Lab Test', 'bio' => 'Full blood work, urine tests & health screenings.', 'icon' => 'fas fa-flask',
         'description' => 'The Lab Test service provides accurate diagnostic testing...'],
        ['name' => 'Maternal Care', 'bio' => 'Pregnancy, delivery & postnatal support.', 'icon' => 'fas fa-baby-carriage',
         'description' => 'Maternal Care supports women through every stage of motherhood...'],
        ['name' => 'Pharmacy', 'bio' => 'Authentic medicines at affordable prices.', 'icon' => 'fas fa-prescription-bottle',
         'description' => 'Our Pharmacy provides 100% authentic medicines...'],
        ['name' => 'Vaccination', 'bio' => 'Child & adult immunization programs.', 'icon' => 'fas fa-syringe',
         'description' => 'Vaccination services for all ages...']
    ];
    
    foreach ($defaultServices as $service) {
        $stmt = $pdo->prepare("INSERT INTO services (name, bio, icon, description) VALUES (?, ?, ?, ?)");
        $stmt->execute([$service['name'], $service['bio'], $service['icon'], $service['description']]);
    }
    
    // Refetch services
    $stmt = $pdo->query("SELECT * FROM services ORDER BY id ASC");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>City Care Clinic | Quality Healthcare for Your Family</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<!-- Header Section -->
<header>
    <div class="top-bar">
        <div class="container">
            <div class="contact-info-top">
                <span><i class="fas fa-phone-alt"></i> Emergency: 0712345678</span>
                <span><i class="fas fa-map-marker-alt"></i> RNG plaza 1st Floor CBD</span>
                <span><i class="fas fa-envelope"></i> contact@citycareclinic.com</span>
            </div>
        </div>
    </div>
    
    <div class="main-header">
        <div class="container">
            <div class="logo">CITY CARE CLINIC</div>
            <button class="mobile-menu-btn" id="menuBtn">
                <i class="fas fa-bars"></i>
            </button>
            <nav id="mainNav">
                <a href="index.php#home">HOME</a>
                <a href="index.php#services">SERVICES</a>
                <a href="index.php#about">ABOUT US</a>
                <a href="index.php#contact">CONTACT</a>
                <a href="index.php#appointment" class="btn-schedule">BOOK Appointment</a>
            </nav>
        </div>
    </div>
</header>

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="container">
        <h1>QUALITY HEALTHCARE <br> FOR YOUR FAMILY</h1>
        <p>We care for your health with compassion and advanced medical technology.</p>
        <div class="hero-buttons">
            <a href="#appointment" class="btn-primary">Book Appointment</a>
            <a href="https://wa.me/254712345678" class="btn-secondary" target="_blank">WhatsApp Us</a>
        </div>
    </div>
</section>

<!-- Working Hours Banner -->
<div class="hours-banner">
    <div class="container">
        <div class="hours-item">
            <i class="far fa-clock"></i>
            <div>
                <strong>Working Hours</strong>
                <span>MON-SAT: 8AM - 8PM</span>
            </div>
        </div>
        <div class="hours-item">
            <i class="fas fa-ambulance"></i>
            <div>
                <strong>Emergency Line</strong>
                <span>0712345678</span>
            </div>
        </div>
    </div>
</div>

<!-- Services Section - Dynamically from Database -->
<section id="services" class="services">
    <div class="container">
        <h2>Our Medical Services</h2>
        <p class="section-subtitle">Comprehensive healthcare services under one roof</p>
        <div class="service-grid">
            <?php foreach($services as $service): ?>
            <div class="service-card">
                <i class="<?php echo $service['icon']; ?>"></i>
                <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                <p><?php echo htmlspecialchars($service['bio']); ?></p>
                <a href="service.php?id=<?php echo $service['id']; ?>" class="btn-details">
                    Read More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- About Us Section -->
<section id="about" class="about">
    <div class="container">
        <h2>About City Care Clinic</h2>
        <p class="section-subtitle">We Care For Your Health</p>
        <div class="about-text">
            <p>We are committed to offering our patients quality healthcare with a gentle touch. Our team uses modern technology and continuous training to achieve the best outcomes for every patient.</p>
        </div>
        
        <h3>Meet Our Senior Doctors</h3>
        <div class="doctor-grid">
            <div class="doctor-card">
                <img src="images/portrait-black-female-african-doctor-sitting-portrait-black-female-african-doctor-sitting-working-hospital-169415053.webp" alt="Dr. Sarah Johnson">
                <h4>Dr. Sarah Johnson</h4>
                <p class="doctor-title">MBBS, MD - Internal Medicine</p>
                <p class="doctor-exp"><i class="fas fa-certificate"></i> 15+ years experience</p>
                <p class="doctor-cert">ACLS Certified | Gold Medalist</p>
            </div>
            <div class="doctor-card">
                <img src="images/depositphotos_207262582-stock-photo-portrait-young-smiling-doctor-stethoscope.jpg" alt="Dr. Michael Omondi">
                <h4>Dr. Michael Omondi</h4>
                <p class="doctor-title">MBChB, MMed - Obstetrics & Gynecology</p>
                <p class="doctor-exp"><i class="fas fa-certificate"></i> 12+ years experience</p>
                <p class="doctor-cert">Maternal Health Specialist | KMA Member</p>
            </div>
            <div class="doctor-card">
                <img src="images/depositphotos_5480747-stock-photo-the-young-black-doctor.jpg" alt="Dr. Lisa Wanjiku">
                <h4>Dr. Lisa Wanjiku</h4>
                <p class="doctor-title">BPharm, Clinical Pharmacy</p>
                <p class="doctor-exp"><i class="fas fa-certificate"></i> 10+ years experience</p>
                <p class="doctor-cert">Vaccination Expert | WHO Certified</p>
            </div>
        </div>
        
        <div class="certificates">
            <h3>Our Certifications & Awards</h3>
            <div class="cert-grid">
                <span>✅ ISO 9001:2025 Certified</span>
                <span>✅ Medical Board Licensed</span>
                <span>✅ WHO Pharmacy Practices</span>
                <span>✅ Maternal Health Excellence 2024</span>
            </div>
        </div>
    </div>
</section>

<!-- Appointment Booking Section -->
<section id="appointment" class="appointment">
    <div class="container">
        <h2>Book an Appointment</h2>
        <p class="section-subtitle">Fill the form below and we'll confirm within 2 hours</p>
        <form action="book-appointment.php" method="POST">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Full Name</label>
                <input type="text" name="name" placeholder="Enter your full name" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email Address</label>
                <input type="email" name="email" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-stethoscope"></i> Select Service</label>
                <select name="service" required>
                    <option value="">-- Choose a service --</option>
                    <?php foreach($services as $service): ?>
                    <option value="<?php echo htmlspecialchars($service['name']); ?>">
                        <?php echo htmlspecialchars($service['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group half">
                    <label><i class="fas fa-calendar"></i> Preferred Date</label>
                    <input type="date" name="date" required>
                </div>
                <div class="form-group half">
                    <label><i class="fas fa-clock"></i> Time Period</label>
                    <select name="period" required>
                        <option value="">Select</option>
                        <option>Morning (8am - 12pm)</option>
                        <option>Mid-Morning (12pm - 3pm)</option>
                        <option>Afternoon (3pm - 6pm)</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn-primary btn-block">Request Appointment</button>
        </form>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact">
    <div class="container">
        <h2>Contact Us</h2>
        <div class="contact-cards">
            <div class="contact-card">
                <i class="fas fa-phone-alt"></i>
                <h4>Call Us</h4>
                <p>0712345678</p>
                <small>24/7 Emergency Line</small>
            </div>
            <div class="contact-card">
                <i class="fab fa-whatsapp"></i>
                <h4>WhatsApp</h4>
                <p><a href="https://wa.me/254712345678" target="_blank">Chat with us →</a></p>
                <small>Quick response</small>
            </div>
            <div class="contact-card">
                <i class="fas fa-envelope"></i>
                <h4>Email</h4>
                <p>contact@citycareclinic.com</p>
                <small>24hr reply</small>
            </div>
        </div>
        
        <!-- Google Map -->
        <div class="map-container">
            <h3>Our Location</h3>
            <div class="map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.8139135797264!2d36.82613147404567!3d-1.2856566356234922!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f1170d3a13529%3A0x6355bf4bc9dc05fd!2sRNG%20Plaza!5e0!3m2!1sen!2ske!4v1776960579252!5m2!1sen!2ske">" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <p class="address"><i class="fas fa-map-marker-alt"></i> RNG plaza 1st floor Nairobi CBD</p>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-logo">City Care Clinic</div>
            <p>Compassionate healthcare for every family</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="admin_login.php"><i class="fas fa-user-shield"></i></a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 City Care Clinic. All rights reserved.</p>
        </div>
    </div>
</footer>

<script>
    const menuBtn = document.getElementById('menuBtn');
    const nav = document.getElementById('mainNav');
    
    menuBtn.addEventListener('click', () => {
        nav.classList.toggle('show');
    });
</script>

</body>
</html>