<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="icon/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="Jquery.js"></script>
  

    <style>*{font-family: "phetsarath ot";}</style>
    <script>
        $(function () {
            $(".search").keyup(function () {
                var search=$('.search').val();
                $.get('data_search.php',{
                    search:search
                },function (output) {
                    $(".table").html(output);
                })
            })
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
        });
    </script>
</head>
<body>
   
    <div class="container-fluid mt-3">
        <div class="card">
            <div class="card-header bg-success text-light text-center">
                <h3>ລາຍງານຂໍ້ມູນ<b></b><spin class="text-warning outline">ສິນຄ້າ</spin></b></h3>  
            </div>
                <div class=" mt-2 ms-3">
                    <a href="form_products.php"class="btn btn-outline-warning add ">
                        <b class="me-1">ເພີ່ມຂໍ້ມູນ</b><i class="fas fa-plus"></i></a>
                </div>
            <div class="card-body">
                <input type="text"class="form-control search" placeholder="ປ້ອນລະຫັດ,ຊື່ສິນຄ້າ,ເພື່ອຄົ້ນຫາ">
                <table class="table table-hover table-striped table-bordered table-sm">
                    <tr>
                        <th class="bg-success text-light">ລະຫັດບາໂຄດ</th>
                        <th class="bg-success text-light">ປະເພດສີນຄ້າ</th>
                        <th class="bg-success text-light">ຊື່ສີນຄ້າ</th>
                        <th class="bg-success text-light">ຈຳນວນ</th>
                        <th class="bg-success text-light">ລາຄາຊື້</th>
                        <th class="bg-success text-light">ລາຄາຂາຍ</th>
                        <th class="bg-success text-light">ໝາຍເຫດ</th>
                        <th class="bg-warning text-light">ແກ້ໄຂ</th>
                        <th class="bg-danger text-light">ລົບ</th>
                    </tr>
                        <?php
                            include("../connect.php");
        
                            $select = mysqli_query($conn,"SELECT c.cate_name, p.pro_name,p.pro_id,p.qty,p.bprice,p.sprice,p.remark
                            from categories as c ,products as p where c.cate_id = p.cate_id");
                            while ($row = mysqli_fetch_array($select)){
                
                          ?>
                  
                    <tr>
                        
                        <td><?php echo $row["pro_id"]; ?></td>
                        <td><?php echo $row["cate_name"]; ?></td>
                        <td><?php echo $row["pro_name"]; ?></td>
                        <td><?php echo $row["qty"]; ?></td>
                        <td><?php echo $row["bprice"]; ?></td>
                        <td><?php echo $row["sprice"]; ?></td>
                        <td><?php echo $row["remark"]; ?></td>
                        <td>
                            <a href="update_products.php?pro_id=<?php echo $row['pro_id']; ?>"
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-cog fa-spin"></i> ແກ້ໄຂ
                            </a>
                        </td>
                        <td>
                            <a href="delete_products.php?pro_id=<?php echo $row['pro_id']; ?>"
                               class="btn btn-danger btn-sm delete">
                                <i class="fas fa-trash-alt delete"></i> ລົບ
                            </a>
                        </td>
                    </tr>
                    <?php
                    
                     }
                    ?>
                </table>
            </div>
            <div class="card-footer"></div>
        </div>
    </div>
</body>
</html>
