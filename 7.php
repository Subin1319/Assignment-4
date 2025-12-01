<?php
require 'vendor/autoload.php'; // PHPMailer autoload

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$email = "";
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);

    // ---------- VALIDATION ----------
    if (empty($email)) {
        $error = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    }

    // ---------- SEND EMAIL WITH PHPMailer ----------
    if (empty($error)) {
        $mail = new PHPMailer(true);

        try {
            // SMTP Settings (MAILTRAP)
            $mail->isSMTP();
            $mail->Host       = "smtp.mailtrap.io";
            $mail->SMTPAuth   = true;
            $mail->Username   = "YOUR_MAILTRAP_USERNAME";
            $mail->Password   = "YOUR_MAILTRAP_PASSWORD";
            $mail->Port       = 2525;

            // Sender & Receiver
            $mail->setFrom('no-reply@example.com', 'Newsletter System');
            $mail->addAddress($email);

            // Email Content
            $mail->isHTML(true);
            $mail->Subject = "Newsletter Subscription Confirmation";
            $mail->Body    = "
                <h2>Thank you for subscribing!</h2>
                <p>You have successfully subscribed to our newsletter.</p>
            ";

            $mail->send();
            $success = "Confirmation email successfully sent to <b>$email</b>!";
            $email = ""; 

        } catch (Exception $e) {
            $error = "PHPMailer Error: " . $mail->ErrorInfo;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Newsletter Subscription</title>
</head>
<body>

<h2>Subscribe to Our Newsletter</h2>

<?php if (!empty($error)): ?>
    <p style="color:red;"><b><?php echo $error; ?></b></p>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <p style="color:green;"><b><?php echo $success; ?></b></p>
<?php endif; ?>

<form method="POST" action="">
    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
    <br><br>
    <button type="submit">Subscribe</button>
</form>

</body>
</html>
