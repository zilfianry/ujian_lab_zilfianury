<?php
include('koneksi.php'); // koneksi ke database
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Administrator</title>
    <style>
        * {
            font-family: "Trebuchet MS";
        }
        body {
            background-color: #f7f7f7;
            text-align: center;
            margin-top: 100px;
        }
        h1 {
            color: salmon;
        }
        form {
            background: #fff;
            border: 1px solid #ccc;
            padding: 20px;
            width: 300px;
            margin: auto;
            border-radius: 8px;
        }
        input[type="text"],
        input[type="password"] {
            width: 90%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: salmon;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #ff8c69;
        }
    </style>
</head>
<body>
    <h1>Login APP EXAM</h1>
    <form action="proses_login.php" method="POST">
        <label>Email:</label><br>
        <input type="text" name="email" required><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>