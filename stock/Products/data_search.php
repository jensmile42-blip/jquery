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
                            $search = $_GET["search"]?? "";
                            $select = mysqli_query($conn,"SELECT c.cate_name, p.pro_name,p.pro_id,p.qty,p.bprice,p.sprice,p.remark
                            from categories as c ,products as p where c.cate_id = p.cate_id 
                            and (p.pro_id like'%$search%'
                            or p.pro_name like'%$search%'
                            or c.cate_id like '%$search%')");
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