<?php
include_once("header.php");
?>
<h1> Admin Computer Stations Page </h1>
<?php
$cnn=mysqli_connect("localhost","root","","cyberacafe");
$qry="select * from computers";
$result=$cnn->query($qry);
while($row=$result->fetch_assoc())
{
    $Computer_Id=$row["Computer_Id"];
    $Computer_Name=$row["Computer_Name"];
    $Status=$row["Status"];
    $Location=$row["Location"];

    echo "<br>$Computer_Id ---- $Computer_Name ---- $Status ---- $Location";

}

?>
<?php
include_once("footer.php");
?>