<!DOCTYPE html>
<html lang="en">
<>
    
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="3;url=index.php">
    <title>Order Placed Successfully</title>
    

    <meta charset="UTF-8">
    <title>Order Placed Successfully</title>
    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .success-container {
            text-align: center;
        }

        .checkmark-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #e6fff1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
            border: 2px solid #2ecc71;
            animation: pop 0.4s ease;
        }

        .checkmark {
            font-size: 50px;
            color: #2ecc71;
        }

        .success-message {
            font-size: 22px;
            color: #333;
        }

        @keyframes pop {
            0% {
                transform: scale(0.5);
                opacity: 0;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
</head>
<body>

<div class="success-container">
    <div class="checkmark-circle">
        <div class="checkmark">✔</div>
    </div>
    <div class="success-message">Order Placed Successfully</div>
</div>

</body>
</html>