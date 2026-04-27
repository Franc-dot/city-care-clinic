<?php
require_once 'config.php';

// Get service ID from URL
$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($service_id <= 0) {
    header('Location: index.php');
    exit();
}

// Fetch service from database
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$service_id]);
$service = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$service) {
    header('Location: index.php');
    exit();
}

// Fetch all services for sidebar/navigation
$stmt = $pdo->query("SELECT id, name FROM services ORDER BY id ASC");
$allServices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title><?php echo htmlspecialchars($service['name']); ?> | City Care Clinic</title>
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

<!-- Service Detail Section -->
<section class="service-detail-page">
    <div class="container">
        <div class="service-detail-wrapper">
            <!-- Main Content -->
            <div class="service-detail-main">
                <div class="service-header">
                    <i class="<?php echo $service['icon']; ?>" style="font-size: 60px; color: #1a4d8c;"></i>
                    <h1><?php echo htmlspecialchars($service['name']); ?></h1>
                    <p class="service-bio-large"><?php echo htmlspecialchars($service['bio']); ?></p>
                </div>
                
                <div class="service-full-description">
                    <h2>Service Overview</h2>
                    <?php 
                    // Display description with paragraphs
                    $description = nl2br(htmlspecialchars($service['description']));
                    echo "<div class='description-content'>$description</div>";
                    ?>
                </div>
                
                <div class="service-cta">
                    <h3>Ready to book this service?</h3>
                    <div class="cta-buttons">
                        <a href="index.php#appointment" class="btn-primary">Book Appointment Now</a>
                        <a href="index.php#contact" class="btn-secondary">Contact Us</a>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="service-detail-sidebar">
                <div class="sidebar-card">
                    <h3><i class="fas fa-stethoscope"></i> Other Services</h3>
                    <ul class="other-services-list">
                        <?php foreach($allServices as $s): ?>
                            <?php if($s['id'] != $service_id): ?>
                                <li>
                                    <a href="service.php?id=<?php echo $s['id']; ?>">
                                        <i class="fas fa-arrow-right"></i> <?php echo htmlspecialchars($s['name']); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="sidebar-card">
                    <h3><i class="fas fa-clock"></i> Working Hours</h3>
                    <ul class="hours-list">
                        <li>Monday - Friday: <strong>8:00 AM - 8:00 PM</strong></li>
                        <li>Saturday: <strong>8:00 AM - 6:00 PM</strong></li>
                        <li>Sunday: <strong>10:00 AM - 4:00 PM</strong></li>
                        <li>Emergency: <strong>24/7 Available</strong></li>
                    </ul>
                </div>
                
                <div class="sidebar-card">
                    <h3><i class="fas fa-envelope"></i> Quick Contact</h3>
                    <p><i class="fas fa-phone"></i> <strong>Call:</strong> 0712345678</p>
                    <p><i class="fab fa-whatsapp"></i> <strong>WhatsApp:</strong> <a href="https://wa.me/254712345678">Chat Now</a></p>
                    <p><i class="fas fa-envelope"></i> <strong>Email:</strong> contact@citycareclinic.com</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-logo">🏥 City Care Clinic</div>
            <p>Compassionate healthcare for every family</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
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