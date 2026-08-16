<?php
    $con=mysqli_connect("localhost:3307", "root", "" ,"yms") or die(mysql_error());
    $conn=mysqli_connect("localhost:3307", "root", "" ,"receipt") or die(mysql_error());
    $connect=mysqli_connect("localhost:3307", "root", "" ,"dispatch") or die(mysql_error());
    $connection=mysqli_connect("localhost:3307", "root", "" ,"customer") or die(mysql_error());
    $connections=mysqli_connect("localhost:3307", "root", "" ,"cust_master") or die(mysql_error());
    $conns=mysqli_connect("localhost:3307", "root", "" ,"sales") or die(mysql_error());

?>