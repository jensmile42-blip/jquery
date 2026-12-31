<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ຟອມແກ້ໄຂຂໍ້ມູນສິນຄ້າ</title>
    <style>*{font-family:'phetsarath ot'}</style>
    <link rel="stylesheet" href="./bootstrap-5.3.8-dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="icon/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="Jquery.js"></script>
    <script>
        $(function () {
            $("#send").click(function () {
                var pro_id = $("#pro_id").val().trim();
                var cate_id = $("#cate_id").val().trim();
                var pro_name = $("#pro_name").val().trim();
                var qty = $("#qty").val().trim();
                var bprice = $("#bprice").val().trim();
                var sprice = $("#sprice").val().trim();
                var remark = $("#remark").val().trim();

                if (!pro_id) {
                    Swal.fire({
                        position: "top",
                        icon: "error",
                        title: "ປ້ອນລະຫັດບາໂຄດ",
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else if (!cate_id) {
                    Swal.fire({
                        position: "top",
                        icon: "warning",
                        title: "ເລືອກປະເພດສິນຄ້າ",
                        width:"360px",
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else if (!pro_name) {
                    Swal.fire({
                        position: "top",
                        icon: "warning",
                        title: "ປ້ອນຊື່ສິນຄ້າ",
                        width:"360px",
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else if (!qty) {
                    Swal.fire({
                        position: "top",
                        icon: "warning",
                        title: "ປ້ອນຈຳນວນ",
                         width:"360px",
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else if (!bprice) {
                    Swal.fire({
                        position: "top",
                        icon: "warning",
                        title: "ປ້ອນລາຄາຊື້",
                         width:"360px",
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else if (!sprice) {
                    Swal.fire({
                        position: "top",
                        icon: "warning",
                        title: "ປ້ອນລາຄາຂາຍ",
                         width:"360px",
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else {
                    $.get("save_update.php", {
                        pro_id: pro_id,
                        cate_id: cate_id,
                        pro_name: pro_name,
                        qty: qty,
                        bprice: bprice,
                        sprice: sprice,
                        remark: remark
                    }, function (output) {
                        $(".show").html(output);
                    });
                }
            });
        });
    </script>
</head>
<body>
    <?php
    include('../connect.php');
    $pro_id = mysqli_real_escape_string($conn, $_GET['pro_id'] ?? '');
    $data = null;

    if ($pro_id !== '') {
        $sql = mysqli_query($conn, "SELECT * FROM products WHERE pro_id='$pro_id'");
        if ($sql) {
            $data = mysqli_fetch_array($sql);
        }
    }
    ?>
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h4 class="text-center mb-0">ຟອມແກ້ໄຂຂໍ້ມູນສິນຄ້າ</h4>
                    </div>
                    <div class="card-body">
                        <form action="" onsubmit="return false;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label for="pro_id">ລະຫັດບາໂຄດ</label>
                                        <input type="text" id="pro_id" class="form-control" value="<?php echo htmlspecialchars($data['pro_id'] ?? ''); ?>" readonly>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="cate_id">ປະເພດສິນຄ້າ</label>
                                        <select class="form-control" id="cate_id">
                                            <option value="">ເລືອກປະເພດສິນຄ້າ</option>
                                            <?php
                                            $cate_sql = mysqli_query($conn, "SELECT * FROM categories");
                                            $current_cate_id = $data['cate_id'] ?? '';
                                            while ($cate = mysqli_fetch_array($cate_sql)) {
                                                $selected = ($cate['cate_id'] == $current_cate_id) ? 'selected' : '';
                                            ?>
                                                <option value="<?php echo htmlspecialchars($cate['cate_id']); ?>" <?php echo $selected; ?>>
                                                    <?php echo htmlspecialchars($cate['cate_name']); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="pro_name">ຊື່ສິນຄ້າ</label>
                                        <input type="text" id="pro_name" class="form-control" value="<?php echo htmlspecialchars($data['pro_name'] ?? ''); ?>">
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="qty">ຈຳນວນ</label>
                                        <input type="text" id="qty" class="form-control" value="<?php echo htmlspecialchars($data['qty'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label for="bprice">ລາຄາຊື້</label>
                                        <input type="text" id="bprice" class="form-control" value="<?php echo htmlspecialchars($data['bprice'] ?? ''); ?>">
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="sprice">ລາຄາຂາຍ</label>
                                        <input type="text" id="sprice" class="form-control" value="<?php echo htmlspecialchars($data['sprice'] ?? ''); ?>">
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="remark">ໝາຍເຫດ</label>
                                        <textarea id="remark" class="form-control" rows="3"><?php echo htmlspecialchars($data['remark'] ?? ''); ?></textarea>
                                    </div>
                                </div>
                                <div class="col-12 text-center mt-3 mb-2">
                                    <a href="select_products.php" class="btn btn-outline-primary" role="button">
                                        <i class="fas fa-arrow-circle-left"></i> ກັບຄືນ
                                    </a>
                                    <button type="button" class="btn btn-info" id="send">
                                        <i class="fas fa-edit"></i> ແກ້ໄຂ
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="show"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3"></div>
        </div>
    </div>
</body>
</html>