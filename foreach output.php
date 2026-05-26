<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Eid Mubarak</h1>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ullam porro explicabo, veritatis nulla aspernatur officia excepturi. Facilis quas ad necessitatibus similique, aliquid ipsum dolor exercitationem. Veritatis molestiae ad placeat quaerat!</p>
    <h2>Multiplication Table (1 to 10)</h2>

<table>
    <tr>
        <th>×</th>
        <?php
        for ($i = 1; $i <= 10; $i++) {
            echo "<th>$i</th>";
        }
        ?>
    </tr>

    <?php
    for ($i = 1; $i <= 10; $i++) {echo "<tr>";
        echo "<th>$i</th>";
        for ($j = 1; $j <= 10; $j++) {
            echo "<td>" . ($i * $j) . "</td>";
        }
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>