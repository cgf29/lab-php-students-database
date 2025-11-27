<?php
// Підключення до бази даних
$conn = new mysqli("localhost", "root", "", "students_db");

// Перевірка підключення
if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}

// Отримання даних з форми
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$group = $_POST['group'];
$hobby = $_POST['hobby'];
$programming_languages = $_POST['programming_languages'];

// SQL запит для додавання студента
$sql = "INSERT INTO students (first_name, last_name, `group`, hobby, programming_languages)
        VALUES ('$first_name', '$last_name', '$group', '$hobby', '$programming_languages')";

if ($conn->query($sql) === TRUE) {
    echo "<!DOCTYPE html>";
    echo "<html>";
    echo "<head><meta charset='UTF-8'><title>Успіх</title></head>";
    echo "<body>";
    echo "<h1>Студента успішно додано!</h1>";
    echo "<p><a href='students.php'>Повернутися до списку</a></p>";
    echo "</body>";
    echo "</html>";
} else {
    echo "Помилка: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
