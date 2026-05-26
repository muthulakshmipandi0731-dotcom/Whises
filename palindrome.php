 <?php
$a=$_GET["name"];
$b=strrev("$a");
if($a==$b){
    echo"palindrome";}
else
    {echo "not palindrome";}


