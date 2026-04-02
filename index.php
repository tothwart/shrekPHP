<?php
$page = "landing";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shrek is love - landing</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
    <?php include "parts/topbar.php"; ?>
    <div class="content">
        <div class="card">
            <h1>Welcome to shrek's landing page!</h1>
            <p>
            Donkey: [looks at a hovel] Whoa, look at that. Who'd wanna live in a place like that? <br>
            Shrek: 'That' would be my home. <br>
            Donkey: Oh... and it is LOVELY! You know, you're really quite a decorator. It's amazing what you've done with such a modest budget. I like that boulder. That is a NICE boulder.
            </p>
        </div>
        <?php include "parts/shrekoclicker.php"; ?>
        <div class="card">
            <h2>Add more shrekoquotes:</h2>
            <input type="text" id="newShrekoquote">
        </div>
    </div>
</body>
</html>
