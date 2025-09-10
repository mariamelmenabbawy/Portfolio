<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);

    // بريدك الذي ستستقبل عليه الرسائل
    $recipient = "mariamelmenbawyy@gmail.com";
    $subject = "New message from $name";

    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n\n";
    $email_content .= "Message:\n$message\n";

    $email_headers = "From: $name <$email>";

    if (mail($recipient, $subject, $email_content, $email_headers)) {
        echo "Message sent successfully!";
    } else {
        echo "Oops! Something went wrong, message not sent.";
    }
} else {
    echo "Invalid request";
}
?>
