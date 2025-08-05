<!DOCTYPE html>
<html>
<head>
    <title>Contact Form</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
    <center>
    <h1>Contact Us</h1>

    <form action="mail.php" method="post"> 
     <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Message:</label><br>
    <textarea name="message" required></textarea><br><br>

    <input type="submit" value="Send Message" name="submit" class="a">
    </form>

</center>
</body>
</html>