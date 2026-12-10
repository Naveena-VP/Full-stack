<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Message Sent</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .message-box {
            width: 500px;
            padding: 40px;

            border: 2px solid #111111;

            text-align: center;
        }

        .message-box h1 {
            font-size: 30px;
        }

        .message-box span {
            color: #555555;
        }

        .back {
            display: inline-block;

            margin-top: 25px;

            padding: 12px 20px;

            background: #ffd400;

            color: #111111;

            text-decoration: none;

            font-weight: bold;
        }

    </style>

</head>

<body>

    <div class="message-box">

        <h1>Thank You, <?php echo $name; ?>!</h1>

        <p>Your message has been received.</p>

        <p>
            <strong>Email:</strong>
            <?php echo $email; ?>
        </p>

        <p>
            <strong>Message:</strong>
            <?php echo $message; ?>
        </p>

        <a href="index.html" class="back">
            BACK TO PORTFOLIO
        </a>

    </div>

</body>

</html>

<?php

} else {

    echo "Invalid request.";

}

?>