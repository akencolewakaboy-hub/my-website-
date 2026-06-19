<?php
session_start();

$data = $_SESSION["form_data"] ?? [];

if (!$data) {
    header("Location: index.php");
    exit();
}

unset($_SESSION["form_data"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <style>
        body{
            margin:0;
            font-family: Arial, sans-serif;
            background:#e6e6e6;
            padding:40px;
        }
        .box{
            width:420px;
            margin:0 auto;
            background:#fff;
            padding:25px;
            border-radius:8px;
            box-shadow:0 0 15px rgba(0,0,0,0.15);
        }
        p{
            font-size:18px;
            margin:10px 0;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Your Information</h2>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($data["name"]); ?></p>
        <p><strong>Username:</strong> <?php echo htmlspecialchars($data["username"]); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($data["phone"]); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($data["email"]); ?></p>
        <p><strong> Password:</strong> <?php echo htmlspecialchars($data["password"]); ?></p>
    </div>
</body>
</html>