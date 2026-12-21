 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
include("../connect.php");
$name =$_GET["name"] ?? "";
$remark =$_GET["remark"]?? "";
$select =mysqli_query($conn,"select *from categories where cate_name='$name'");
$check=mysqli_num_rows($select);
if($check<>0){
    echo "<script>
            Swal.fire({
            icon:'error',
            text:'ສີນຄ້າປະເພດນີ້ມີເເລ້ວ',
            })
            window.setTimeout(function(){
    location='select_categories.php';
    },1500);
          </script>";
}else{
    $sql =mysqli_query($conn,"insert into categories set cate_name='$name',remark='$remark'");
    if($sql){
        echo "<script>
        Swal.fire({
        icon:'success',
        text:'ບັນທືກຂໍ້ມູນສຳເລັດ',
        width:'360px'
        });
        </script>";
    }else{
        echo "ບັນທືກຂໍ້ມູນລົ້ມເຫຼວ";
    }
}

?>