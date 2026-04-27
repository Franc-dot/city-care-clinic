<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $service = htmlspecialchars($_POST['service']);
    $date = htmlspecialchars($_POST['date']);
    $period = htmlspecialchars($_POST['period']);
    
    $error = null;
    
    // CHECK 1: Validate date is not in the past
    $today = date('Y-m-d');
    if ($date < $today) {
        $error = "You cannot book an appointment for a past date. Please select a future date.";
    }
    
    // CHECK 2: Count total appointments for this specific date and service
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointment WHERE appointment_date = ? AND service = ?");
    $stmt->execute([$date, $service]);
    $serviceCount = $stmt->fetchColumn();
    
    if ($serviceCount >= 3) {
        $error = "Sorry, the $service service is fully booked for $date. Only 3 appointments are allowed per day for this service. Please choose another date.";
    }
    
    // CHECK 3: Count total appointments for this date across ALL services (overall clinic limit)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointment WHERE appointment_date = ?");
    $stmt->execute([$date]);
    $totalDailyCount = $stmt->fetchColumn();
    
    if ($totalDailyCount >= 15) {
        $error = "Sorry, the clinic is fully booked for $date. Maximum 15 appointments per day across all services. Please choose another date.";
    }
    
    // CHECK 4: Prevent double booking - same person, same service, same date
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointment WHERE appointment_date = ? AND email = ? AND service = ?");
    $stmt->execute([$date, $email, $service]);
    $existingBooking = $stmt->fetchColumn();
    
    if ($existingBooking > 0) {
        $error = "You have already booked a $service appointment for $date. Only one booking per person per service per day is allowed.";
    }
    
    // If no errors, save to database
    if ($error === null) {
        try {
            $stmt = $pdo->prepare("INSERT INTO appointment (name, email, service, appointment_date, period, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
            $stmt->execute([$name, $email, $service, $date, $period]);
            
            // Get remaining slots for this service on this date
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointment WHERE appointment_date = ? AND service = ?");
            $stmt->execute([$date, $service]);
            $currentCount = $stmt->fetchColumn();
            $remainingSlots = 3 - $currentCount;
            
            // Success HTML
            echo "<!DOCTYPE html>
            <html>
            <head>
                <title>Appointment Confirmed</title>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <style>
                    body { font-family: Arial, sans-serif; text-align: center; padding: 50px 20px; background: #f5f7fb; }
                    .success-box { background: white; max-width: 500px; margin: auto; padding: 40px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
                    h2 { color: #28a745; }
                    .info-box { background: #e8f0fe; padding: 15px; border-radius: 10px; margin: 20px 0; }
                    .btn { display: inline-block; margin-top: 20px; padding: 12px 30px; background: #ff7a2f; color: white; text-decoration: none; border-radius: 30px; }
                    .remaining { color: #1a4d8c; font-weight: bold; }
                </style>
            </head>
            <body>
                <div class='success-box'>
                    <h2>Appointment Request Sent!</h2>
                    <p>Thank you <strong>" . htmlspecialchars($name) . "</strong>.</p>
                    <p>We will confirm your <strong>" . htmlspecialchars($service) . "</strong> appointment on <strong>$date</strong> ($period).</p>
                    <div class='info-box'>
                        <strong>📊 Availability Update:</strong><br>
                        <span class='remaining'>$remainingSlots slot(s) remaining</span> for $service on $date.
                    </div>
                    <a href='index.php' class='btn'>← Back to Home</a>
                </div>
            </body>
            </html>";
            
        } catch (PDOException $e) {
            echo "<!DOCTYPE html>
            <html>
            <head>
                <title>Error</title>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <style>
                    body { font-family: Arial; text-align: center; padding: 50px 20px; background: #f5f7fb; }
                    .error-box { background: white; max-width: 500px; margin: auto; padding: 40px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
                    h2 { color: #dc3545; }
                    .btn { display: inline-block; margin-top: 20px; padding: 12px 30px; background: #ff7a2f; color: white; text-decoration: none; border-radius: 30px; }
                </style>
            </head>
            <body>
                <div class='error-box'>
                    <h2>Database Error</h2>
                    <p>There was an error processing your request. Please try again later.</p>
                    <a href='index.php' class='btn'>← Back to Home</a>
                </div>
            </body>
            </html>";
        }
    } else {
        // Display error message
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Booking Failed</title>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <style>
                body { font-family: Arial, sans-serif; text-align: center; padding: 50px 20px; background: #f5f7fb; }
                .error-box { background: white; max-width: 500px; margin: auto; padding: 40px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
                h2 { color: #dc3545; }
                .error-message { background: #f8d7da; padding: 15px; border-radius: 10px; margin: 20px 0; color: #721c24; }
                .btn { display: inline-block; margin-top: 20px; padding: 12px 30px; background: #ff7a2f; color: white; text-decoration: none; border-radius: 30px; }
            </style>
        </head>
        <body>
            <div class='error-box'>
                <h2> Booking Failed</h2>
                <div class='error-message'>
                    <i class='fas fa-exclamation-triangle'></i> " . htmlspecialchars($error) . "
                </div>
                <a href='index.php#appointment' class='btn'>← Try Another Date</a>
            </div>
        </body>
        </html>";
    }
} else {
    echo "Invalid request method.";
}
?>