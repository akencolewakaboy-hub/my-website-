<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <style>
        body{
            margin:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:flex-start;
            background:#d0d0d0;
            font-family: Arial, sans-serif;
        }
        .card{
            width: 420px;
            margin-top: 70px;
            background: #f6e6d8;
            border: 10px solid #c97a72;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
            padding: 30px 25px 35px;
        }
        h1{
            text-align:center;
            font-size: 28px;
            margin: 0 0 10px;
        }
        .step{
            text-align:center;
            font-size: 20px;
            margin-bottom: 25px;
            color:#333;
        }
        .card input{
            width: 100%;
            padding: 14px 12px;
            margin-bottom: 16px;
            border: 1px solid #c7b0a3;
            background: transparent;
            outline: none;
            font-size: 16px;
            box-sizing: border-box;
        }
        .btn{
            display:block;
            width: 140px;
            margin: 20px auto 0;
            padding: 12px 0;
            border: none;
            background: #17a34a;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }
        .btn:hover{
            background:#148a3f;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>CREATE YOUR ACCOUNT</h1>
    <div class="step">Your Information</div>

    <form action="submission.csv.php" method="post">
        <input type="text" name="name" placeholder="Full Name" required>

        <input type="text" name="username" placeholder="Username"
               pattern="^\S+$"
               title="Username must be one word with no spaces."
               required>

        <input type="text" name="phone" placeholder="Phone Number"
               pattern="^[0-9]+$"
               title="Phone number must contain numbers only."
               required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password"
               pattern="^[0-9]+$"
               title="Password must contain numbers only."
               required>

        <input type="password" name="confirm_password" placeholder="Confirm Password"
               pattern="^[0-9]+$"
               title="Confirm password must contain numbers only."
               required>

        <button type="submit" class="btn" name="submit">submit</button>
    </form>
</div>

</body>
</html>