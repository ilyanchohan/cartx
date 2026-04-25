<?php
require_once 'config/db.php';
require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

include 'includes/header.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
    $email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : '';
    $message = isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '';
    
    if (!empty($name) && !empty($email) && !empty($message)) {
        try {
            // Save to database
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $message]);
            
            // Send email using PHPMailer
            $mail = new PHPMailer(true);
            
            // SMTP configuration (adjust these settings)
            $mail->isSMTP();
            $mail->Host = 'localhost';  // Change to your SMTP host
            $mail->SMTPAuth = false;
            $mail->Port = 1025;  // Typical mailhog port for local development
            
            // Email settings
            $mail->setFrom('noreply@cartx.local', 'CartX Store');
            $mail->addAddress($email);
            $mail->Subject = 'Thank you for contacting CartX';
            $mail->isHTML(true);
            
            $mail->Body = "
                <h2>Thank you for your message</h2>
                <p>Hi $name,</p>
                <p>We've received your message and will get back to you as soon as possible.</p>
                <p><strong>Your Message:</strong></p>
                <p>$message</p>
                <p>Best regards,<br>CartX Team</p>
            ";
            
            $mail->AltBody = "Thank you for your message, $name. We'll get back to you soon.";
            
            // Try to send, but don't fail if email doesn't work
            try {
                $mail->send();
            } catch (Exception $e) {
                // Email failed but form still submitted
                error_log("Email failed: " . $mail->ErrorInfo);
            }
            
            $success_message = 'Thank you! Your message has been received. We\'ll get back to you soon.';
            
        } catch (Exception $e) {
            $error_message = 'Error submitting your message. Please try again.';
        }
    } else {
        $error_message = 'Please fill in all fields.';
    }
}

$page_title = 'Contact Us - CartX';
?>

<div class="page-container">
    <div class="contact-container">
        <div class="contact-form">
            <h1>Get in Touch</h1>
            <p>Have a question? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            
            <?php if ($success_message): ?>
                <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="name">Name *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required
                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea 
                        id="message" 
                        name="message" 
                        rows="6" 
                        required
                        style="resize: vertical;"
                    ><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" class="submit-button">Send Message</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
