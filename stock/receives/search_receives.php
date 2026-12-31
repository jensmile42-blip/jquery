<?php 
include("../connect.php");
 $date1 = $_GET['date1'] ??""; 
 $date2 = $_GET['date2']?? "";
 $sql = mysqli_query($conn,"select
a.r_id,b.pro_id,b.pro_name,a.r_qty,a.r_bprice,
a.r_date,a.r_time,a.r_amount,a.remark from receives as a,products as b where
a.pro_id=b.pro_id and r_date between '$date1' and '$date2' order by a.r_id
desc"); 
 $select = mysqli_query($conn,"select sum(r_amount)from receives where
r_date between'$date1'and '$date2'"); $r_amount = mysqli_fetch_array($select);
?>
<p>
  ລາຍງານຂໍ້ມູນການນຳເຂົ້າສີນລະຫວ່າງວັນທີ <?=$date1?> ຫາ <?=$date2?>
  ລວມເປັນເງີນທັງໝົດ:
  <button class="btn btn-info">
    <?php echo number_format($r_amount['sum(r_amount)']);?> kip
  </button>
</p>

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
      <?php $a=1; while($row = mysqli_fetch_array($sql)){ ?>
      <td><?php echo $a;?></td>
      <td><?php echo $row["pro_id"];?></td>
      <td><?php echo $row["pro_name"];?></td>
      <td><?php echo $row["r_qty"];?></td>
      <td><?php echo Number_format($row['r_bprice'])."ກີບ";?></td>
      <td><?php echo Number_format($row['r_amount'])."ກີບ";?></td>
      <td><?php echo $row["r_date"]."   ".$row['r_time'];?></td>
      <td><?php echo $row["remark"]."   ".$row['r_time'];?></td>
    </tr>
    <?php $a++; } ?>
  </tbody>
</table>
