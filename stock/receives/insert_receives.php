
<?php
include("../connect.php");

$pro_id   = $_GET["pro_id"] ?? "";
$qty      = $_GET["r_qty"] ?? "";
$r_bprice = $_GET["r_bprice"] ?? "";
$r_amount = $_GET["r_amount"] ?? "";
$remark   = $_GET["remark"] ?? "";

$sql = mysqli_query(
    $conn,
    "INSERT INTO receives (pro_id, r_qty, r_bprice, r_amount, r_date, r_time, remark)
     VALUES ('$pro_id', '$qty', '$r_bprice', '$r_amount', CURDATE(), CURTIME(), '$remark')"
);

if ($sql) {
    mysqli_query(
        $conn,
        "UPDATE products
         SET qty = qty + '$qty', bprice = '$r_bprice'
         WHERE pro_id = '$pro_id'");
    echo "<script>
        Swal.fire({
            position: 'top',
            icon: 'success',
            title: 'ບັນທຶກສຳເລັດ',
            showConfirmButton: false,
            timer: 1500,
            width: '360px',
            height:'400px',
        });
        window.setTimeout(function() {
            location.reload();
        }, 1500);
    </script>";
}else {
    $err = addslashes(mysqli_error($conn));
    echo "<script>
        Swal.fire({
        width:'360px',
        height:'200px',
            position: 'top',
            icon: 'error',
            title: 'ບັນທຶກບໍ່ສຳເລັດ',
            text: '{$err}'
        });
    </script>";
}
?>