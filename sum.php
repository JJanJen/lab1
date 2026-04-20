<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP to Python - Janisis Juca</title>
</head>
<body>
    <h2>Sum App</h2>
    <p>Created by Janisis Juca</p>

    <form method="POST" action="">
        <label for="num1">Number 1:</label>
        <input type="text" id="num1" name="num1">
        <br><br>

        <label for="num2">Number 2:</label>
        <input type="text" id="num2" name="num2">
        <br><br>

        <input type="submit" name="submit" value="Calculate">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num1 = $_POST["num1"];
        $num2 = $_POST["num2"];

        $command = escapeshellcmd("python3 sum.py $num1 $num2");
        $output = shell_exec($command);

        echo "<h3>Result from Python script:</h3>";
        echo "<p>$output</p>";
    }
    ?>
</body>
</html>
