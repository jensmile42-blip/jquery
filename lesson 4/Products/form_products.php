<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>*{font-family:'phetsarath ot'}</style>
    <link
      rel="stylesheet"
      href="./bootstrap-5.3.8-dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="icon/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="Jquery.js"></script>
<script>
  $(function () {
    $("#save").click(function () {
      var name = $("#pro_name").val();
      var qty = $("#qty").val();
      var bprice = $("#bprice").val();
      var sprice = $("#sprice").val();
      var remark = $("#remark").val();

      if (!name) {
        Swal.fire({
          title: "ບັນທຶກຂໍ້ມູນບໍ່ໄດ້",
          icon: "error",
          text: "ກະລຸນາປ້ອນຊື່ສິນຄ້າ",
          confirmButtonText: "OK",
          width: "300px"
        });
      } else if (!qty) {
        Swal.fire({
          title: "ບັນທຶກຂໍ້ມູນບໍ່ໄດ້",
          icon: "warning",
          text: "ກະລຸນາປ້ອນຈຳນວນສິນຄ້າ",
          confirmButtonText: "OK",
          width: "300px"
        });
      } else if(!bprice) {
        Swal.fire({
            title:"ບັນທືກຂໍ້ມູນບໍ່ໄດ້",
            icon:"warning",
            text:"ກະລຸນາປ້ອນລາຄາຊື້",
            confirmButtonText:"OK",
            width:"300px"
        })
      } else if(!sprice) {
        Swal.fire({
            title:"ບັນທືກຂໍ້ມູນບໍ່ໄດ້",
            icon:"warning",
            text:"ກະລຸນາປ້ອນລາຄາຂາຍ",
            confirmButtonText:"OK",
            width:"300px"
        })
      } else {
        $.get(
          "insert_categories.php",
          {
            name: pro_name,
            qty: qty,
            bprice: bprice,
            sprice: sprice,
            remark: remark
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
    <div class="containeeer-fluid mt-5">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="card">
                 <div class="card-header text-center text-light bg-success">
                    <h3>ຟອມບັນທືກສິນຄ້າ</h3>
                 </div>
                 <div class="card-body">
                  <form action="4">
                    <div class="row">
                        <div class="form-group mb-1">
                            <label for="">ຊື່ສິນຄ້າ:</label>
                            <input type="text"id="pro_name"class="form_control"
                            placeholder="ກະລຸນາປ້ອນສີນຄ້າ">
                        </div>

                        <div class="form-group mb-1">
                            <label for="">ຈຳນວນ:</label>
                            <input type="text"id="qty"class="form_control"
                            placeholder="ກະລຸນາປ້ອນຈຳນວນ">
                        </div>

                        <div class="form-group mb-1">
                            <label for="">ລາຄາຊື້:</label>
                            <input type="text"id="bprice"class="form_control"
                            placeholder="ກະລຸນາປ້ອນລາຄາຊື້">
                        </div>

                        <div class="form-group mb-1">
                            <label for="">ລາຄາຂາຍ</label>
                            <input type="text"id="sprice"class="form_control"
                            placeholder="ກະລຸນາປ້ອນລາຄາຂາຍ">
                        </div>

                        <div class="form-group mb-1">
                            <label for="">ໝາຍເຫດ:</label>
                            <textarea type="text"id="remark"class="form_control"
                            placeholder="ກະລຸນາປ້ອນຄວາມຄິດເຫັນ"name=""id=""></textarea>
                        </div>
                        <div class="form-group text-center mb-4">
                            <div class="mt-2">
                            <button type="button"class="btn btn-outline-primary"id="save">
                                <i class="fas fa-save"></i>ບັນທືກ</button>
                            <button type="button"class="btn btn-outline-danger">
                                <i class="fas fa-redo fa -spin"></i>ຍົກເລີກ</button>
                            </div>
                        </div>
                    </div>
                  </form>
                 </div>
                 <div class="card-footer">
                 <div class="show"></div>
                 </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>


