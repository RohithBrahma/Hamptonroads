<?php
session_start();
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!empty($_POST['website'])) {
        exit;
    }

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '') {
        $_SESSION['form_error'] = "Something went wrong. Please try again.";
        header("Location: ../contact-us/index.php");
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO contact_messages (name, email, subject, message)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if ($stmt->execute()) {
        $_SESSION['form_success'] = "Thank you! Your message has been sent.";
    } else {
        $_SESSION['form_error'] = "Something went wrong. Please try again.";
    }

    $stmt->close();
    $conn->close();

    header("Location: ../contact-us/index.php");
    exit;
}