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


// ВЫВОД ПОСЛЕДНИХ 5 СООБЩЕНИЙ

$sql = "SELECT name, message, created_at FROM feedback ORDER BY created_at DESC LIMIT 5";
$result = $conn->query($sql); //запрос к бд

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $name = htmlspecialchars($row['name']);
        $message = htmlspecialchars($row['message']);
        $date = date('d.m.Y', strtotime($row['created_at']));
        
        echo '<div class="message-item">';
        echo '<strong>' . $name . '</strong>';
        echo '<p>' . $message . '</p>';
        echo '<span class="message-date">' . $date . '</span>';
        echo '</div>';
    }
} else {
    echo '<div class="message-item">Пока нет сообщений. Будьте первым!</div>';
}

$conn->close();
?>  