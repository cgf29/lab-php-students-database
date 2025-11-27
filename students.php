<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>База даних студентів</title>
</head>
<body>
    <h1>Додати студента</h1>

    <form method="POST" action="add_student.php">
        <p>
            <label>Ім'я:</label><br>
            <input type="text" name="first_name" required>
        </p>

        <p>
            <label>Прізвище:</label><br>
            <input type="text" name="last_name" required>
        </p>

        <p>
            <label>Група:</label><br>
            <input type="text" name="group" required>
        </p>

        <p>
            <label>Хобі:</label><br>
            <input type="text" name="hobby">
        </p>

        <p>
            <label>Мови програмування:</label><br>
            <input type="text" name="programming_languages">
        </p>

        <p>
            <input type="submit" value="Додати студента">
        </p>
    </form>

    <hr>

    <h2>Список студентів</h2>

    <?php
    // Підключення до бази даних
    $conn = new mysqli("localhost", "root", "", "students_db");

    // Перевірка підключення
    if ($conn->connect_error) {
        die("Помилка підключення: " . $conn->connect_error);
    }

    // Запит для отримання всіх студентів
    $sql = "SELECT * FROM students";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Ім'я</th>";
        echo "<th>Прізвище</th>";
        echo "<th>Група</th>";
        echo "<th>Хобі</th>";
        echo "<th>Мови програмування</th>";
        echo "</tr>";

        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["student_id"] . "</td>";
            echo "<td>" . $row["first_name"] . "</td>";
            echo "<td>" . $row["last_name"] . "</td>";
            echo "<td>" . $row["group"] . "</td>";
            echo "<td>" . $row["hobby"] . "</td>";
            echo "<td>" . $row["programming_languages"] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>Немає студентів в базі даних</p>";
    }

    $conn->close();
    ?>

</body>
</html>
