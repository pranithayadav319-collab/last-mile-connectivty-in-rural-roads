<?php
require_once '../config.php';
$page_title = 'Contact Us';
include '../header.php';
include '../navbar.php';

// Handle form submission
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);
    
    // Basic validation
    if (!empty($name) && !empty($email) && !empty($message)) {
        // Here you would typically send an email or save to database
        $success_message = "Thank you for contacting us! We'll respond within 24 hours.";
        
        // Clear POST data to prevent resubmission
        $_POST = array();
    } else {
        $error_message = "Please fill in all required fields.";
    }
}
?>

<main class="page-content">
    <div class="container">
        <h1>Contact Us</h1>
        
        <div class="contact-wrapper">
            <div class="contact-info">
                <h2>Get in Touch</h2>
                <div class="info-item">
                    <h3>📍 Address</h3>
                    <p>Rural Road Project<br>
                    Ministry of Rural Development<br>
                    New Delhi - 110001, India</p>
                </div>
                
                <div class="info-item">
                    <h3>📞 Phone</h3>
                    <p>+91 11 23456789<br>
                    Toll Free: 1800-123-4567</p>
                </div>
                
                <div class="info-item">
                    <h3>✉️ Email</h3>
                    <p>info@ruralroadproject.org<br>
                    support@ruralroadproject.org</p>
                </div>
                
                <div class="info-item">
                    <h3>🕒 Working Hours</h3>
                    <p>Monday to Friday: 9:00 AM - 6:00 PM<br>
                    Saturday: 10:00 AM - 2:00 PM</p>
                </div>
            </div>
            
            <div class="contact-form">
                <h2>Send us a Message</h2>
                
                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-error"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" id="contactForm">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="5" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
        
        <div class="office-locations">
            <h2>Regional Offices</h2>
            <div class="offices-grid">
                <div class="office">
                    <h3>North Zone</h3>
                    <p>Chandigarh</p>
                </div>
                <div class="office">
                    <h3>South Zone</h3>
                    <p>Bangalore</p>
                </div>
                <div class="office">
                    <h3>East Zone</h3>
                    <p>Kolkata</p>
                </div>
                <div class="office">
                    <h3>West Zone</h3>
                    <p>Mumbai</p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../footer.php'; ?>