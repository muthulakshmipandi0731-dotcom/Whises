<?php
//if(isset($_POST["Submit"])){
    $a=$_POST["V1"];
//
//}

$a=$_POST["V1"];
$b=$_POST["V2"];

$c=range(1,$b);
foreach($c as $d){
    echo $d." x $a = ".($d*$a);
    echo"<br>";
}
?>