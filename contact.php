<?php

// ПОДКЛЮЧЕНИЕ К БАЗЕ ДАННЫХ

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dota2";

$conn = new mysqli($servername, $username, $password, $dbname); //подключение к бд

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}


// ОБРАБОТКА ФОРМЫ

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);
    
    $sql = "INSERT INTO feedback (name, email, message) VALUES ('$name', '$email', '$message')";
    
    if ($conn->query($sql) === TRUE) {
        echo "✅ Сообщение отправлено!";
    } else {
        echo "❌ Ошибка: " . $conn->error;
    }
}

$conn->close();
?>