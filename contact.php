<?php
$page = "contact";
$email = NULL;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shrek is love - contacts</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
    <?php include "parts/topbar.php"; ?>
    <div class="content">
        <div class="card">
            <h1>Contacts</h1>
            <h2>Subscribe to our newsletter:</h2>
            <form method="GET" action="contact.php">
                <input type="text" name="email" id="usrEmail">
                <input type="submit" value="Submit">
            </form>
            <?php if($email !== NULL) echo "<p>You have subscribed on email: </p>" . $_GET["email"]; ?>
        </div>
        <div class="card">
            <h2>Shrek:</h2>
            <p>
            Adress: Awful Bog Str. 1,  Malanland, Gropenschafen, 18981 <br>
            Phone number: -666 897 1234 45 <br>
            Email: shrek.bogmastesr@shrekomail.org
            </p>
            <h2>Donkey:</h2>
            <p>
            Adress: Awful Bog Str. 2,  Malanland, Gropenschafen, 17542 <br>
            Phone number: -666 897 1234 45 <br>
            Email: donkey@shrekomail.org
            </p>
            <h2>Princess Diana:</h2>
            <p>
            Adress: The Castle, 00001 <br>
            Phone number: -666 000 0000 03 <br>
            Email: kingdomly.diana@shrekomail.org
            </p>
        </div>
</body>
</html>
