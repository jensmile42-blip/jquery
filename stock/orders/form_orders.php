<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../icon/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../Jquery.js"></script>
    <style>
        * { font-family: "phetsarath ot"; }
    </style>
    <script>
        $(function () {
            $("#pro_id").keyup(function () {
                var pro_id = $("#pro_id").val();
                $.get("get_orders.php", { pro_id: pro_id }, function (output) {
                    $("#pro_name").val(output);
                });
                $.get("get_sprice.php", { pro_id: pro_id }, function (output) {
                    $("#o_sprice").val(output);
                });
            });

            // ການຄິດໄລ່ເງິນລວມ
            $("#o_sprice, #o_qty").keyup(function () {
                var o_sprice = parseInt($("#o_sprice").val(), 10) || 0;
                var o_qty = parseInt($("#o_qty").val(), 10) || 0;
                var totals = o_sprice * o_qty;
                $("#o_amount").val(totals);
            });
        });
    </script>
</head>
<body>
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header text-white bg-info">
                        <h3 class="text-center">ບັນທຶກຂໍ້ມູນການຂາຍສິນຄ້າ</h3>
                    </div>
                    <div class="card-body">
                        <form action="">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label for="pro_id">ລະຫັດສິນຄ້າ</label>
                                        <input type="number" class="form-control" placeholder="1001:ປ້ອນລະຫັດ" id="pro_id">
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="pro_name">ຊື່ສິນຄ້າ</label>
                                        <input type="text" class="form-control" placeholder="ປ້ອນຊື່ສິນຄ້າ" id="pro_name" readonly>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="o_qty">ຈຳນວນ</label>
                                        <input type="number" class="form-control" placeholder="ປ້ອນຈຳນວນ:1-10000" id="o_qty">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <label for="o_sprice">ລາຄາຂາຍ</label>
                                        <input type="number" class="form-control" placeholder="ສະແດງລາຄາ" id="o_sprice">
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="o_amount">ເງິນລວມ</label>
                                        <input type="number" class="form-control" placeholder="ສະແດງເງິນລວມ" id="o_amount" readonly>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="remark">ໝາຍເຫດ</label>
                                        <textarea class="form-control" placeholder="ໝາຍເຫດ/ບໍ່ບັງຄັບ" id="remark"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group text-center mt-4">
                                <button type="button" class="btn btn-outline-success send">
                                    <i class="fas fa-save"></i> ບັນທຶກ
                                </button>
                                <button type="reset" class="btn btn-outline-danger">
                                    <i class="fas fa-times"></i> ຍົກເລີກ
                                </button>
                            </div>
                            <div class="show"></div>
                        </form>
                    </div>
                    <div class="card-footer"></div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card card-body">
                    <?php
                    include("../connect.php");
                    $sql = mysqli_query($conn, "SELECT MAX(bill_no) FROM orders");
                    $results = mysqli_fetch_array($sql);
                    ?>
                    <h3 class="text-center">
                        <b>ເລກທີໃບບິນ
                        <?php
                        if (empty($results[0])) {
                            echo "00001";
                        } else {
                            echo $results[0] + 1;
                        }
                        ?>
                        </b>
                    </h3>
                    <table class="table">
                        <tr>
                            <th>ລຳດັບ</th>
                            <th>ລາຍການ</th>
                            <th>ຈຳນວນ</th>
                            <th>ລາຄາຂາຍ</th>
                            <th>ເງິນລວມ</th>
                            <th>ລົບ</th>
                        </tr>
                        <?php
                        $select = mysqli_query(
                            $conn,
                            "SELECT a.pro_name, b.* FROM products AS a, orders AS b WHERE a.pro_id = b.pro_id AND b.bill_status = ''"
                        );
                        $a = 1;
                        while ($data = mysqli_fetch_array($select)) {
                        ?>
                        <tr>
                            <td><?= $a; ?></td>
                            <td><?= $data['pro_name']; ?></td>
                            <td><?= $data['o_qty']; ?></td>
                            <td><?= $data['o_sprice']; ?></td>
                            <td><?= $data['o_amount']; ?></td>
                            <td>
                                <a href="delete_orders.php?o_id=<?= $data['o_id']; ?>" class="btn btn-danger delete">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php
                            $a++;
                        }

                        $o_amount = mysqli_query($conn, "SELECT SUM(o_amount) FROM orders WHERE bill_status = ''");
                        $s_amount = mysqli_fetch_array($o_amount);
                        ?>
                        <tr>
                            <td colspan="5" class="text-end">ເງິນລວມທັງໝົດ</td>
                            <td><?= number_format((float)($s_amount[0] ?? 0)) . " ກີບ"; ?></td>
                        </tr>
                    </table>
                    <div class="form-group text-center">
                        <a href="update_bill.php" class="btn btn-outline-primary">
                            <i class="fas fa-print"></i> ອອກໃບບິນ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>