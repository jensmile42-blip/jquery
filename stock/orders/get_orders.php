<?php
include("../connect.php");
$pro_id = $_GET["pro_id"]?? "";
$sql = mysqli_query($conn,"
select pro_name from products where pro_id='$pro_id'");
$data = mysqli_fetch_array($sql);
if($data){
    echo $data['pro_name'];
}else{
    echo "ບໍ່ມີຂໍ້ມູນ";
}

?>