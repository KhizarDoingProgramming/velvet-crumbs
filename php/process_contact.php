<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strip_tags(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);

    // In a real application, you would send an email or save to a database
    // For this demonstration, we'll just redirect back with a success message
    
    // Check if fields are not empty
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../contact.php?status=error");
        exit;
    }

    // Success redirect
    echo "<script>
        alert('Thank you for your message, $name! We\'ll get back to you soon. 🧁');
        window.location.href = '../index.php';
    </script>";
} else {
    header("Location: ../contact.php");
    exit;
}
?>
