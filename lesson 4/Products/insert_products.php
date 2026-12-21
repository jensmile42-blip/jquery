
<?php
include("../connect.php");

$pro_id   =  $_GET["pro_id"] ?? "";
$pro_name =  $_GET["pro_name"] ?? "";
$qty      =  $_GET["qty"] ?? "";
$bprice   =  $_GET["bprice"] ?? "";
$sprice   =  $_GET["sprice"] ?? "";
$cate_id  =  $_GET["cate_id"] ?? "";
$remark   =  $_GET["remark"] ?? "";

$select = mysqli_query($conn, "select pro_name from products where pro_id='$pro_id'");
$check = mysqli_num_rows($select);

if ($check <> 0) {
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'ລະຫັດສີນຄ້ານີ້ມີເເລ້ວ',
            width:'350px'
            
        });
    </script>";
} else {
    $insert = mysqli_query($conn, "insert into products
        (pro_id, pro_name, qty, bprice, sprice, cate_id, remark)
        values('$pro_id', '$pro_name', '$qty', '$bprice', '$sprice', '$cate_id', '$remark')");

    if ($insert) {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'ບັນທືກຂໍ້ມູນສຳເລັດ',
                width:'350px',
            })

             window.setTimeout(function(){
    location='select_products.php';
    },1500);
        </script>";
    } else {
        echo "ບັນທືກຂໍ້ມູນຫຼົ້ມເຫຼວ " . mysqli_error($conn);
    }
}
?>