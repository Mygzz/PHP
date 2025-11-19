<?php
// Initialize variables
$name = $email = $subject = $message = "";
$errors = [];
$success = "";

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Validate Name
    if (empty($_POST["name"])) {
        $errors['name'] = "Name is required.";
    } else {
        $name = htmlspecialchars(trim($_POST["name"]));
    }

    // Validate Email
    if (empty($_POST["email"])) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    } else {
        $email = htmlspecialchars(trim($_POST["email"]));
    }

    // Validate Subject
    if (empty($_POST["subject"])) {
        $errors['subject'] = "Subject is required.";
    } else {
        $subject = htmlspecialchars(trim($_POST["subject"]));
    }

    // Validate Message
    if (empty($_POST["message"])) {
        $errors['message'] = "Message is required.";
    } else {
        $message = htmlspecialchars(trim($_POST["message"]));
    }

    // If no errors → success
    if (empty($errors)) {
        $success = "Your message has been submitted successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Contact Form</title>

    <style>
        /* Temporary styling for error messages */
        .error { color: red; font-size: 14px; margin-bottom: 10px; }
        .success { color: green; font-size: 16px; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="contact-container">
    <h1>Contact</h1>

    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <form method="post">

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?= $name ?>">
        <?php if (isset($errors['name'])): ?>
            <p class="error"><?= $errors['name'] ?></p>
        <?php endif; ?>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?= $email ?>">
        <?php if (isset($errors['email'])): ?>
            <p class="error"><?= $errors['email'] ?></p>
        <?php endif; ?>

        <label for="subject">Subject:</label>
        <input type="text" id="subject" name="subject" value="<?= $subject ?>">
        <?php if (isset($errors['subject'])): ?>
            <p class="error"><?= $errors['subject'] ?></p>
        <?php endif; ?>

        <label for="message">Message:</label>
        <textarea id="message" name="message" rows="4"><?= $message ?></textarea>
        <?php if (isset($errors['message'])): ?>
            <p class="error"><?= $errors['message'] ?></p>
        <?php endif; ?>

        <button type="submit">Submit</button>
    </form>
</div>

</body>
</html>
