<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // Your email
    $to = "dharmikatechsolutions@gmail.com";

    // Subject
    $email_subject = "New Contact Form Submission: $subject";

    // Body
    $email_body = "You have received a new message from the contact form:\n\n";
    $email_body .= "Name: $name\n";
    $email_body .= "Email: $email\n";
    $email_body .= "Subject: $subject\n";
    $email_body .= "Message:\n$message\n";

    // Headers
    $headers = "From: $name <$email>\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Send email
    if (mail($to, $email_subject, $email_body, $headers)) {
        echo "<h2>✅ Thank you $name, your message has been sent successfully!</h2>";
    } else {
        echo "<h2>❌ Sorry, there was an error sending your message. Please try again later.</h2>";
    }
}
?>
