<?php
    include("../connect.php");
    $pro_id = $_GET["pro_id"]?? "";
    $o_qty = $_GET["o_qty"]?? "";
    $o_sprice = $_GET["o_sprice"]?? "";
    $o_amount = $_GET["o_amount"]?? "";
    $remark = $_GET["remark"]?? "";
    //ຄຳສັງກວບສອບຈຳນວນສີນຄ້າບໍ່ພໍຂາຍ
     $select = mysqli_query($conn,"select qty from products where pro_id = '$pro_id'and qty < '$o_qty'");
    $check  = mysqli_num_rows($select);
    if($check <> 0 ){
        echo
        "<script>
        Swal.fire({
        icon:'error',
        title:'ສີນຄ້າບໍ່ພໍຂາຍ',
        confirmButtonText:'ຕົກລົງ',
        timer:1500,
        )}
        </script>";
    }else{
$select = mysqli_query(
    $conn,
    "INSERT INTO orders (pro_id, o_qty, o_sprice, o_amount, o_date, o_time, remark)
     VALUES ('$pro_id', '$o_qty', '$o_sprice', '$o_amount', CURDATE(), CURTIME(), '$remark')"); 
  if($select){
    mysqli_query($conn,"update products set qty = qty='$o_qty',sprice='$o_sprice'
    where pro_id='$pro_id");
    echo
    "<script>
    Swal.fire({
    position:'top',
    icon:'success',
    title:'ບັນທືນການຂາຍສຳເລັດ',
    showconfirmButton:false,
    timer:1500,
    })
    window.setTimeout(function(){
    location.reload();
    },1500);
    </script>";
  }else{
    echo"ຫຼົ້ມເຫຼວ";
  }

 }
?>