<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>*{font-family:'phetsarath ot'}</style>
    <link rel="stylesheet" href="./bootstrap-5.3.8-dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="icon/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="Jquery.js"></script>
    <script>
        $(function () {
            $("#send").click(function () {
                var cate_id = $("#cate_id").val().trim();
                var cate_name = $("#cate_name").val().trim();
                var remark = $("#remark").val().trim();

                if (cate_name === "") {
                    Swal.fire({
                        position: "top",
                        icon: "error",
                        title: "ປ້ອນປະເພດສິນຄ້າ",
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else {
                    $.get("save_update.php", {
                        cate_id: cate_id,
                        cate_name: cate_name,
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
    $cate_id = mysqli_real_escape_string($conn, $_GET['cate_id'] ?? '');
    $data = null;

    if ($cate_id !== '') {
        $sql = mysqli_query($conn, "SELECT * FROM categories WHERE cate_id='$cate_id'");
        if ($sql) {
            $data = mysqli_fetch_array($sql);
        }
    }
    ?>
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h4 class="text-center mb-0">ຟອມແກ້ໄຂຂໍ້ມູນ</h4>
                    </div>
                    <div class="card-body">
                        <form action="" onsubmit="return false;">
                            <div class="row">
                                <div class="form-group mb-2">
                                    <label for="cate_id">ລະຫັດປະເພດສິນຄ້າ</label>
                                    <input type="text" id="cate_id" class="form-control" value="<?php echo htmlspecialchars($data['cate_id'] ?? ''); ?>" readonly>
                                </div>
                                <div class="form-group mb-2">
                                    <label for="cate_name">ຊື່ປະເພດສິນຄ້າ</label>
                                    <input type="text" id="cate_name" class="form-control" value="<?php echo htmlspecialchars($data['cate_name'] ?? ''); ?>">
                                </div>
                                <div class="form-group mb-2">
                                    <label for="remark">ໝາຍເຫດ</label>
                                    <textarea id="remark" class="form-control" rows="3"><?php echo htmlspecialchars($data['remark'] ?? ''); ?></textarea>
                                </div>
                                <div class="form-group text-center mb-2">
                                    <a href="select_categories.php" class="btn btn-outline-primary" role="button">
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
            <div class="col-md-2"></div>
        </div>
    </div>
</body>
</html>