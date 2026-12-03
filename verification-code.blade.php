<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial, sans-serif; color: #333">

    <h2>Email verification</h2>

    <p>Thank you for registering on our website.</p>

    <p>Your verification code is:</p>

    <div style="font-size: 32px;
                font-weight: bold;
                letter-spacing: 6px;
                padding: 15px;
                background: #f2f2f2;
                text-align: center;">
        {{ $code }}
    </div>

    <p>This code is valid for 10 minutes.</p>

    <p>Please do not share this code with anyone.</p>

    <p>
        If you did not register on our website,
        you can ignore this email.
    </p>

</body>
</html>