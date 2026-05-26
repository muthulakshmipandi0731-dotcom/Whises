<!-- <!-- <?php
echo "hello";
?> -->

<!-- <?php
$a=array(1,2,3,4,5,6,7,8,9,10);
foreach($a as $b){
   // echo $b."<br>";
}

$a=array(1,2,3,4,5,6,7,8,9,10);
foreach($a as $b){
    echo $b. " % 2 = ". ($b%2)."<br>"."<br>";
}

?> --> 
<!-- 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action="foreach output.php" method="post">
    <label for="">Name</label>
    <input type="table", name=V1, placeholder="Enter your name">
    <br><br>
    <label for="">age</label>
    <input type="number", name=V4>
    <br><br>
    <input type="submit", value="Submit">
</form>
    
</body>
</html> -- -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="foreach output.php" method="post">
        Enter a number:
        <input type="number" name="num" required>
        <input type="submit" name="submit" value="generate table">
    </form>
    
</body>
</html>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = $_POST['num'];

    echo "<h3>Table of $num</h3>";
    echo "<table>";
    echo "<tr><th>Expression</th><th>Result</th></tr>";

    for ($i = 1; $i <= 10; $i++) {
        echo "<tr>";
        echo "<td>$num × $i</td>";
        echo "<td>" . ($num * $i) . "</td>";
        echo "</tr>";
    }
        
}

