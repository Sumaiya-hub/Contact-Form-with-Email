<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $message =  $_POST['message'];

        $to = "sumayaafrin323@gmail.com"; 
        $subject = "New Contact Form Submission";
        $body = "Name: $name\nEmail: $email\nMessage:\n$message";
        $headers = "From: $email";


         if (mail($to, $subject, $body, $headers)) {
            echo "<p style='color:green;'>Message sent successfully!</p>";
        } else {
            echo "<p style='color:red;'>Message failed to send.</p>";
        }
  }

?>