<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Area Calculator - Janisis Juca</title>
</head>
<body>

<h1>Rectangle Area Calculator</h1>
<p>By Janisis Juca</p>

<form method="POST">
    <label>Length:</label>
    <input type="text" name="length"><br><br>

    <label>Width:</label>
    <input type="text" name="width"><br><br>

    <input type="submit" value="Calculate Area">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $length = $_POST["length"];
    $width = $_POST["width"];

    $command = escapeshellcmd("python3 area.py $length $width");
    $output = shell_exec($command);

    echo "<h3>Result:</h3>";
    echo "<p>$output</p>";
}
?>

</body>
</html>
