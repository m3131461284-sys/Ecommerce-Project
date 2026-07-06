<?php

include("includes/database.php");
include("includes/header.php");

/* SEND MESSAGE */

if(isset($_POST['send_message'])){

    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $insert_message = "INSERT INTO contact_messages
    (
        name,
        email,
        subject,
        message
    )

    VALUES
    (
        '$name',
        '$email',
        '$subject',
        '$message'
    )";

    $run_message = mysqli_query($conn, $insert_message);

    if($run_message){

        echo "<script>alert('Message Sent Successfully')</script>";

    } else {

        echo "<script>alert('Message Not Sent')</script>";

    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="style.css">

    <link rel="icon" href="images/amzaon_icon.png">
    
</head>

<body class="contact-us-background">

    <!-- Contact us -->

    <div class="container">

        <h1 class="h1-heading">Contact Us</h1>

        <form method="POST" class="contact-form">

            <input class="contact-info-input"
            type="text"
            name="name"
            placeholder="Your Name"
            required>

            <input class="contact-info-input"
            type="email"
            name="email"
            placeholder="Your Email"
            required>

            <input class="contact-info-input"
            type="text"
            name="subject"
            placeholder="Subject"
            required>

            <textarea class="contact-textarea-input"
            name="message"
            placeholder="Your Message"
            required></textarea>

            <button id="snd-msg-button"
            type="submit"
            name="send_message">

            Send Message

            </button>

        </form>

        <div class="contact-info">

            <h2>Our Contact Info</h2>

            <p>Email: info@example.com</p>

            <p>Phone: +92 300 1234567</p>

            <p>Address: 123 Main Street, City, Pakistan</p>

        </div>

        <iframe class="map"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3245.1234567890!2d74.3587!3d31.5204!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3919030a00000001%3A0x123456789abcdef!2sExample%20Location!5e0!3m2!1sen!2s!4v1610000000000!5m2!1sen!2s"
        allowfullscreen=""
        loading="lazy">

        </iframe>

    </div>

</body>
</html>

<?php

include("includes/footer.php");

?>