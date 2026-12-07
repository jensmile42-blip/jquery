<?php
    include('connect.php');
    $cate_id=$_GET['cate_id']?? "";
    $cate_name=$_GET['cate_name']?? "";
    $remark=$_GET['remark']?? ""; 
    $sql=mysqli_query($conn,"UPDATE categories SET  cate_name='$cate_name', remark='$remark'
    where cate_id='$cate_id'");
    if($sql){
    echo "<script>
    Swal.fire({
    position:'center',
    icon:'success',
    title:'ການເເກ້ໄຂ້ຂໍ້ມູນສຳເລັດ',
    showCofirmButton:false,
    confirmButtonText:'OK',
    timer:1500,})
    window.setTimeout(function(){
    },1500);
    </script>";
    }else{
        echo "ການເເກ້ໄຂລົ້ມເຫຼວ";
    }
       

?>