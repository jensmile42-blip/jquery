<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ຟອມບັນທຶກສິນຄ້າ</title>
    <style>
      * {
        font-family: "phetsarath ot";
      }
    </style>
    <link
      rel="stylesheet"
      href="./bootstrap-5.3.8-dist/css/bootstrap.min.css"
    />
    <link rel="stylesheet" href="icon/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="Jquery.js"></script>
    <script>
      $(function () {
        $("#save").click(function () {
          var pro_id = $("#pro_id").val();
          var pro_name = $("#pro_name").val();
          var qty = $("#qty").val();
          var bprice = $("#bprice").val();
          var sprice = $("#sprice").val();
          var cate_id = $("#cate_id").val();
          var remark = $("#remark").val();

          if (!pro_id) {
            Swal.fire({
              title: "ປ້ອນລະຫັດສິນຄ້າ",
              icon: "error",
              text: "ກົດ OK ເພື່ອດຳເນີນການຕໍ່",
              confirmButtonText: "OK",
              width: "350px",
            });
          } else if (!cate_id) {
            Swal.fire({
              title: "ເລືອກປະເພດສີນຄ້າ",
              icon: "warning",
              text: "ກົດ OK ເພື່ອດຳເນີນການຕໍ່",
              confirmButtonText: "OK",
              width: "350px",
            });
          } else if (!pro_name) {
            Swal.fire({
              title: "ປ້ອນຊື່ສີນຄ້າ",
              icon: "warning",
              text: "ກົດ OK ເພື່ອດຳເນີນການຕໍ່",
              confirmButtonText: "OK",
              width: "350px",
            });
          } else if (!qty) {
            Swal.fire({
              title: "ປ້ອນຈຳນວນສີນຄ້າ",
              icon: "warning",
              text: "ກົດ OK ເພື່ອດຳເນີນການຕໍ່",
              confirmButtonText: "OK",
              width: "350px",
            });
          } else if (!bprice) {
            Swal.fire({
              title: "ປ້ອນລາຄາຊື້",
              icon: "warning",
              text: "ກົດ OK ເພື່ອດຳເນີນການຕໍ່",
              confirmButtonText: "OK",
              width: "350px",
            });
          } else if (!sprice) {
            Swal.fire({
              title: "ປ້ອນລາຄາຂາຍ",
              icon: "warning",
              text: "ກົດ OK ເພື່ອດຳເນີນການຕໍ່",
              confirmButtonText: "OK",
              width: "350px",
            });
          } else {
            $.get(
              "insert_products.php",
              {
                pro_id: pro_id,
                pro_name: pro_name,
                qty: qty,
                bprice: bprice,
                sprice: sprice,
                cate_id: cate_id,
                remark: remark,
              },
              function (output) {
                $(".show").html(output);
              }
            );
          }
        });
      });
    </script>
  </head>
  <body>
    <div class="container-fluid mt-5">
      <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
          <div class="card">
            <div class="card-header text-center text-light bg-info">
              <h3>ຟອມບັນທຶກສິນຄ້າ</h3>
            </div>
            <div class="card-body">
              <form action="4">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group mb-2">
                      <label for="pro_id">ລະຫັດບາໂຄດ:</label>
                      <input
                        type="number"
                        class="form-control"
                        id="pro_id"
                        placeholder="ປ້ອນລະຫັດບາໂຄດ"
                      />
                    </div>

                    <div class="form-group mb-2">
                      <label for="cate_id">ຊື່ປະເພດສິນຄ້າ:</label>
                      <select class="form-control" id="cate_id">
                        <option value="">ເລື່ອກປະເພດສີນຄ້າ</option>
                        <?php
                          include("../connect.php");
                          $sql = mysqli_query($conn, "select * from categories");
                          while ($data = mysqli_fetch_array($sql)) {
                        ?>
                          <option value="<?php echo $data['cate_id']; ?>">
                            <?php echo $data['cate_name']; ?>
                          </option>
                        <?php } ?>
                      </select>
                    </div>

                    <div class="form-group mb-2">
                      <label for="pro_name">ຊື່ສິນຄ້າ:</label>
                      <input
                        type="text"
                        id="pro_name"
                        class="form-control"
                        placeholder="ປ້ອນຊື່ສີນຄ້າ"
                      />
                    </div>

                    <div class="form-group mb-2">
                      <label for="qty">ຈຳນວນ:</label>
                      <input
                        type="number"
                        id="qty"
                        class="form-control"
                        placeholder="00"
                      />
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group mb-2">
                      <label for="bprice">ລາຄາຊື້:</label>
                      <input
                        type="number"
                        id="bprice"
                        class="form-control"
                        placeholder="000.00"
                      />
                    </div>

                    <div class="form-group mb-2">
                      <label for="sprice">ລາຄາຂາຍ:</label>
                      <input
                        type="number"
                        id="sprice"
                        class="form-control"
                        placeholder="000.0"
                      />
                    </div>

                    <div class="form-group mb-2">
                      <label for="remark">ໝາຍເຫດ:</label>
                      <textarea
                        name="remark"
                        id="remark"
                        class="form-control"
                        placeholder="ໃຊ້ຄວາມຄິດເຫັນ/ບໍ່ບັງຄັບ"
                      ></textarea>
                    </div>
                  </div>

                  <div class="col-12 text-center mt-3 mb-2">
                    <button
                      type="button"
                      class="btn btn-outline-primary"
                      id="save"
                    >
                      <i class="fas fa-save"></i> ບັນທຶກ
                    </button>
                    <button type="reset" class="btn btn-outline-danger">
                      <i class="fas fa-redo fa-spin"></i> ຍົກເລີກ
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