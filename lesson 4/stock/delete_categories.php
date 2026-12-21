<?php
    include("../connect.php");
    $cate_id=$_GET["cate_id"]?? "";
    $sql="delete from categories where cate_id=$cate_id";
    $delete=mysqli_query($conn,$sql);
    if($delete){
        echo"<script>location='select_categories.php';</script>";
    }else{
        echo" ບໍ່ສາມາດລົບຂໍ້ມູນໄດ້!!!";
        
    }mysqli_close($conn);
?>