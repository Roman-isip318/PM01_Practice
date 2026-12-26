<?php
$db = mysqli_connect("localhost", "root", "", "foundry_db");

if (isset($_POST['submit'])) {
    $equipment = $_POST['equipment'];
    $problem = $_POST['problem'];
    
    $sql = "INSERT INTO repair_requests (equipment, problem) VALUES ('$equipment', '$problem')";
    mysqli_query($db, $sql);
}

$result = mysqli_query($db, "SELECT * FROM repair_requests");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Заявки на ремонт</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="box">
        <h2>Система заявок: Сухоложское Литье</h2>
        
        <form method="POST" onsubmit="return checkForm()">
            <label>Выберите оборудование:</label>
            <select name="equipment">
                <option value="Индукционная печь №1">Индукционная печь №1</option>
                <option value="Формовочный пресс">Формовочный пресс</option>
                <option value="Конвейерная лента">Конвейерная лента</option>
                <option value="Стержневой автомат">Стержневой автомат</option>
            </select>
            
            <label>Описание неисправности:</label>
            <input type="text" name="problem" id="problem" placeholder="Что случилось?">
            <input type="submit" name="submit" value="Отправить заявку">
        </form>

        <h3>Активные заявки:</h3>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Оборудование</th>
                <th>Проблема</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr><td>" . $row['id'] . "</td><td>" . $row['equipment'] . "</td><td>" . $row['problem'] . "</td></tr>";
            }
            ?>
        </table>
    </div>

    <script>
        function checkForm() {
            var text = document.getElementById("problem").value;
            if (text == "") {
                alert("Опишите неисправность перед отправкой!");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
