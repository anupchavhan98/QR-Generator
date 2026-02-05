<!DOCTYPE html>
<html>
<head>
    <title>QR Code Generator</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            width: 350px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
        }
        button {
            padding: 10px 20px;
            background: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }
        img {
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>QR Code Generator</h2>

    <form method="post">
        <input type="text" name="link" placeholder="Paste your link here" required>
        <button type="submit">Generate QR</button>
    </form>

    <?php
    if (!empty($_POST['link'])) {
        $link = urlencode($_POST['link']);
        $qr = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=".$link;
        echo "<img src='$qr'>";
    }
    ?>
</div>

</body>
</html>
