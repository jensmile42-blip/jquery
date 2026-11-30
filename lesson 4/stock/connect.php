<?php
$server="localhost";
$user="root";
$password="";
$db_name="db_stock";
$conn=mysqli_connect($server,$user,$password,$db_name);
mysqli_set_charset($conn,"utf8");
if($conn){
    echo"yes";
}else{
    echo" ການເຊືອ່ມໂຍງລົ້ມເຫຼວ" .mysqli_connect_error();
}

?>