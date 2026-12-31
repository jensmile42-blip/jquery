<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet"href="./bootstrap-5.3.8-dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="icon/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="Jquery.js"></script>
    <style>*{font-family: "phetsarath ot"};</style>
    <script>
        $(function() {
           $(".delete").on("click", function (e) {
                e.preventDefault();
                const href = $(this).attr("href");
                Swal.fire({
                    title: "ທ່ານຕ້ອງການລົບຂໍ້ມູນຫຼືບໍ່!",
                    icon: "error",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "OK",
                    cancelButtonText: "ຍົກເລີກ",
                    width:'360px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.location.href = href;
                    }
                });
            });
        })
    </script>
</head>
<body>
   <?php
    include("../connect.php");
    $sql = mysqli_query($conn, "SELECT * FROM categories");
    ?>
    <div class="container-fluid mt-3">
        <div class="card">
            <div class="card-header bg-success text-light text-center">
                <h3>ລາຍງານຂໍ້ມູນປະເພດສິນຄ້າ</h3>
            </div>

             <div class=" mt-2 ms-3">
                    <a href="form_categories.php"class="btn btn-outline-warning add ">
                        <b class="me-1">ເພີ່ມຂໍ້ມູນ</b><i class="fas fa-plus"></i></a>
                </div>

            <div class="card-body">
                <table class="table table-hover table-striped table-bordered table-sm">
                    <tr>
                        <th class="bg-success text-light">ລຳດັບ</th>
                        <th class="bg-success text-light">ປະເພດສີນຄ້າ</th>
                        <th class="bg-success text-light">ໝາຍເຫດ</th>
                        <th class="bg-success text-light">ແກ້ໄຂ</th>
                        <th class="bg-danger text-light">ລົບ</th>
                    </tr>
                    <?php
                    $a = 1;
                    while ($data = mysqli_fetch_array($sql)) {
                    ?>
                    <tr>
                        <td><?php echo $a; ?></td>
                        <td><?php echo $data["cate_name"]; ?></td>
                        <td><?php echo $data["remark"]; ?></td>
                        <td>
                            <a href="update_categories.php?cate_id=<?php echo $data['cate_id']; ?>" 
                                 class="btn btn-warning btn-sm">
                                <i class="fas fa-cog fa-spin"></i> ແກ້ໄຂ
                            </a>
                        </td>
                        <td>
                            <a href="delete_categories.php?cate_id=<?php echo $data['cate_id']; ?>"
                                class="btn btn-danger btn-sm">
                                <i class="fas fa-trash-alt"></i> ລົບ
                            </a>
                        </td>
                    </tr>
                    <?php
                    $a++;
                    }
                    ?>
                </table>
            </div>
            <div class="card-footer"></div>
        </div>
    </div>
</body>
</html>