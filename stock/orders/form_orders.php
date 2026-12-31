<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <link
      rel="stylesheet"
      href="../bootstrap-5.3.8-dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../icon/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../Jquery.js"></script>
    <style>*{font-family: "phetsarath ot"};</style>
    <script>
               $(function(){
            $("#pro_id").keyup(function () {
                var pro_id = $("#pro_id").val();
                $.get("get_orders.php",{
                    pro_id:pro_id
                },function(output){
                    $("#pro_name").val(output);
                })
                $.get("get_sprice.php",{
                    pro_id:pro_id

                },function(output){
                    $("#o_sprice").val(output);
                })
            })
            //ການຄິດໄລ່ເງີນລວມ
            $("#o_sprice").keyup(function(){
                var o_sprice = parseInt($("#o_sprice").val());
                var o_qty = parseInt($("#o_qty").val());
                var totals = parseInt(o_sprice * o_qty)|| 0;$("#o_amount").val(totals);
            })
            $("#o_qty").keyup(function(){
                var o_sprice = parseInt($("#o_sprice").val());
                var o_qty = parseInt($("#o_qty").val());
                var totals = parseInt(o_sprice * o_qty)|| 0;$("#o_amount").val(totals);
            })
            $(".send").click(function () {
                var pro_id = $("#pro_id").val();
                var o_qty = $("#o_qty").val();
                var o_sprice = $("#o_sprice").val();
                var o_amount = $("#o_amount").val();
                var remark = $("#remark").val();
                $.get("insert_orders.php",{
                    pro_id : pro_id,
                    o_qty : o_qty,
                    o_sprice : o_sprice,
                    o_amount : o_amount,
                    remark : remark
                },function(output){
                    $(".show").html(output);
                })
            })
        })
    </script>
</head>
<body>
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header text-white bg-info">
                        <h3 align="center">ບັນທືກຂໍ້ມຸນການຂາຍສີນຄ້າ</h3>
                    </div>
                    <div class="card-body">
                        <form action="">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-groud mb-2">
                                        <label for="">ລະຫັດສີນຄ້າ</label>
                                        <input type="number"class="form-control"
                                        placeholder="1001:ປ້ອນລະຫັດ"id="pro_id">
                                    </div>
                                    <div class="form-groud mb-2">
                                        <label for="">ຊື່ສິນຄ້າ</label>
                                        <input type="text"class="form-control"
                                        placeholder="ປ້ອນຊື່ສີນຄ້າ"id="pro_name"readonly>
                                    </div>
                                    <div class="form-groud mb-2">
                                        <label for="">ຈຳນວນ</label>
                                        <input type="text"class="form-control"
                                        placeholder="ປ້ອນຈຳນວນ:1-10000"id="o_qty">
                                    </div>
                                    </div>
                                    <div class="col-md-5">
                                    <div class="form-groud mb-2">
                                        <label for="">ລາຄາຂາຍ</label>
                                        <input type="text"class="form-control"
                                        placeholder="ສະເເດງລາຄາ"id="o_sprice">
                                    </div>
                                    <div class="form-groud mb-2">
                                        <label for=""> ເງີນລວມ</label>
                                        <input type="number"class="form-control"
                                        placeholder="ສະເເດງເງີນລວມ"id="o_amount"readonly>
                                    </div>
                                    <div class="form-groud mb-2">
                                        <label for="">ໝາຍເຫດ</label>
                                        <textarea type="text"class="form-control"
                                        placeholder="ໝາຍເຫດ/ບໍ່ບັງຄັດ"id="remark"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group text-center mt-4">
                                <button type="button"class="btn btn-outline-success send">
                                    <i class="fas fa-redo fa-save"></i> ບັນທືກ
                                </button>
                                <button type="reset"class="btn btn-outline-danger">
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
                    $sql = mysqli_query($conn,"select max(bill_no)from orders");
                    $results = mysqli_fetch_array($sql);
                    ?>
                    <h3 class="text-center "><b">ເລກທີໃບບີນ
                    <?php
                    if($results[0]==""){
                        echo"00001";
                    }else{
                        echo $results[0]+1;
                    }
                    ?>
                   </b> </h3>
                   <table class="table">
                    <tr>
                        <th>ລຳດັບ</th>
                        <th>ລາຍການ</th>
                        <th>ຈຳນວນ</th>
                        <th>ເງີນລວມ</th>
                        <th>ລົບ</th>
                    </tr>
                    <?php
                    $select = mysqli_query($conn,"select a.pro_name,b.*from products as a,orders as b where
                    a.pro_id = b.pro_id and bill_status=''");
                    $a=1;
                    while($data = mysqli_fetch_array($select)){
                    ?>
                    <tr>
                        <td><?=  $a;?></td>
                        <td><?=  $data['pro_name']; ?></td>
                        <td><?=  $data['o_qty']; ?></td>
                        <td><?=  $data['o_sprice']; ?></td>
                        <td><?=  $data['o_amount']; ?></td>
                        <td><a href="delete_orders.php?o_id = <?=$data['o_id'];?>
                        "class="btn btn-danger delete">
                        <i class="fas fa-trash-alt"></i>
                         </a></td>
                    </tr>
                    <?php
                    $a++;
                    }
                    $o_amount = mysqli_query($conn,"select sum(o_amount)from orders where bill_status=''");
                    $s_amount = mysqli_fetch_array($o_amount);
                    ?>
                    <tr>
                        <td conlspan='4'class="text-right" >ເງີນລວມທັງໝົດ</td>
                        <td><?= Number_format($s_amount['sum(o_amount)'])."ກີບ";?></td>
                    </tr>
                   </table>
                   <div class="form-grounp text-center">
                    <a href="update_bill.php"class="btn btn-outline-primary">
                        <i class="fas fa-print"></i>ອອກໃບບີນ
                    </a>
                   </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>