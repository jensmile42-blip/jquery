<?php
    include('../connect.php');
    $pro_id=$_GET['pro_id']?? "";
    $cate_id=$_GET['cate_id']?? "";
    $pro_name=$_GET['pro_name']?? "";
    $qty=$_GET['qty']?? "";
    $bprice=$_GET['bprice']?? "";
    $sprice=$_GET['sprice']?? "";
    $remark=$_GET['remark']?? ""; 
    $sql=mysqli_query($conn,"UPDATE products SET 
    
    pro_id = '$pro_id',
    cate_id = '$cate_id',
    pro_name = '$pro_name',
    qty = '$qty',
    bprice = '$bprice',
    sprice = '$sprice',
    remark = '$remark'
    WHERE pro_id = '$pro_id'");
   
    if($sql){
    echo "<script>
    Swal.fire({
    position:'center',
    icon:'success',
    title:'ການເເກ້ໄຂ້ຂໍ້ມູນສຳເລັດ',
    showConfirmButton:false,
    confirmButtonText:'OK',
    width:'350px',
    timer:1500,})
    
    window.setTimeout(function(){
    location='select_products.php';
    },1500);

    </script>";
    }else{
        echo "ການເເກ້ໄຂລົ້ມເຫຼວ".mysqli_error($conn);
    }
       

?>