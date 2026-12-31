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
        $(function () {
            $("#search").click(function () {
                var date1 = $("#date1").val();
                var date2 = $("#date2").val();
                $.get("search_receives.php",{
                    date1 :date1,
                    date2:date2
                },function(output){
                    $(".show_search").html(output);
                })
            })
        })
    </script>
</head>
<body>
    <?php
    include("../connect.php");
    $re = mysqli_query($conn,"select a.r_id,b.pro_id,b.pro_name,a.r_qty,a.r_bprice,a.r_amount,
    a.r_date,a.r_time,a.remark from receives as a ,products as b where a.pro_id=b.pro_id order by a.r_id desc")
    ?>
    <div class="container-fluid mt-4">
        <div class="card">
            <div class="card-header text-center bg-warning">
                ລາຍງານຂໍ້ມູນການນຳເຂົ້າ
            </div>
            <div class="row">
               <div class="col-md-1"></div>
                <div class="col-md-4 mb-3 mb-3 ">
                    ວັນທີ່ເລີ່ມຕົ້ນ
                    <input type="date"id="date1"class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    ວັນທີ່ສີ້ນສຸດ
                    <input type="date"id="date2"class="form-control">
                </div>
                <div class="col-md-3 mb-3">
                    <button class="btn btn-success mt-3"id="search">
                        <i class="fas fa-search "></i>ຄົ້ນຫາ</button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="show_search">
                        <table class="table table-bordered table-sm bg-info">
                        <thead>
                            <tr>
                                <th class="bg-success text-light">ລຳດັບ</th>
                                <th class="bg-success text-light">ລະຫັດສີນຄ້າ</th>
                                <th class="bg-success text-light">ຊື່ສີນຄ້າ</th>
                                <th class="bg-success text-light">ຈຳນວນນຳເຂົ້າ</th>
                                <th class="bg-success text-light">ລາຄາຊື້</th>
                                <th class="bg-success text-light">ເງີນລວມ</th>
                                <th class="bg-success text-light">ວັນທີ ເເລະ ເວລານຳເຂົ້າ</th>
                                <th class="bg-success text-light">ໝາຍເຫດ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                
                           
                         <?php
                         $a=1;
                         while($row = mysqli_fetch_array($re)){
                         ?>
                         <td><?php echo $a;?></td>
                         <td><?php echo $row["pro_id"];?></td>
                         <td><?php echo $row["pro_name"];?></td>
                         <td><?php echo $row["r_qty"];?></td>
                         <td><?php echo Number_format($row['r_bprice'])."ກີບ";?></td>
                         <td><?php echo Number_format($row['r_amount'])."ກີບ";?></td>
                         <td><?php echo $row["r_date"]."   ".$row['r_time'];?></td>
                         <td><?php echo $row["remark"]."   ".$row['r_time'];?></td>
                          </tr>
                          <?php
                          $a++;
                          }
                          ?>
                         </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>