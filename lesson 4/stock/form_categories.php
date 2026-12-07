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
      var name = $("#cate_name").val();
      var remark = $("#remark").val();

      if (!name) {
        Swal.fire({
          title: "ບັນທຶກຂໍ້ມູນບໍ່ໄດ້",
          icon: "error",
          text: "ກະລຸນາປ້ອນປະເພດສິນຄ້າ",
          confirmButtonText: "OK",
          width: "200px"
        });
      } else {
        $.get(
          "insert_categories.php",
          {
            name: name,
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
    <div class="containeeer-fluid mt-4">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="card">
                 <div class="card-header text-center text-light bg-info">
                    <h3>ຟອມບັນທືກປະເພດສິນຄ້າ</h3>
                 </div>
                 <div class="card-body">
                  <form action="4">
                    <div class="row">
                        <div class="form-group">
                            <label for="">ຊື່ປະເພດສິນຄ້າ</label>
                            <input type="text"id="cate_name"class="form_control"
                            placeholder="ກະລູນາປ້ອນປະເພດສີນຄ້າ">
                        </div>
                        <div class="form-group">
                            <label for="">ໝາຍເຫດ</label>
                            <textarea type="text"id="remark"class="form_control"
                            placeholder="ກະລູນາປ້ອນຄວາມຄິດເຫັນ"name=""id=""></textarea>
                        </div>
                        <div class="form-group text-center mb4">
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