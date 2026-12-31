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
                $.get("get_pro_name.php",{
                    pro_id:pro_id
                },function(output){
                    $("#pro_name").val(output);
                })
                $.get("get_bprice.php",{
                    pro_id:pro_id

                },function(output){
                    $("#r_bprice").val(output);
                })
            })
            //ການຄິດໄລ່ເງີນລວມ
            $("#r_bprice").keyup(function(){
                var r_bprice = parseInt($("#r_bprice").val());
                var r_qty = parseInt($("#r_qty").val());
                var totals = parseInt(r_bprice * r_qty)|| 0;$("#r_amount").val(totals);
            })
            $("#r_qty").keyup(function(){
                var r_bprice = parseInt($("#r_bprice").val());
                var r_qty = parseInt($("#r_qty").val());
                var totals = parseInt(r_bprice * r_qty)|| 0;$("#r_amount").val(totals);
            })
        })
        $(function () {
            $(".submit").click(function () {
                var pro_id = $("#pro_id").val();
                var r_qty = $("#r_qty").val();
                var r_bprice = $("#r_bprice").val();
                var r_amount = $("#r_amount").val();
                var remark = $("#remark").val();
                if(!pro_id){
                    Swal.fire({
                        icon:'warning',
                        width:'360px',
                        title:'ກະລຸນາປ້ອນລະຫັດສິນຄ້າ',
                        showConfirmButton:false,
                        timer:1500,
                    })
                }else if(!r_qty){
                    Swal.fire({
                        icon:'warning',
                         width:'360px',
                        title:' ກະລຸນາປ້ອນຈຳນວນ',
                        showConfirmButton:false,
                        timer:1500,
                    })
                }else{
                    $.get("insert_receives.php",{
                        pro_id:pro_id,
                        r_qty: r_qty,
                        r_bprice : r_bprice,
                        r_amount: r_amount,
                        remark :remark
                    },function(output){
                        $('.a').html(output);
                    })
                }
            })
            
        })
    </script>
</head>
<body>
    <div class="container-fluid mt-3">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-dark text-light text-center">
                        <h2><span class=" text-withe">ຟອມບັນທືກຂໍ້ມູນການນຳເຂົ້າ</span></h2>
                    </div>
                    <div class="card-body">
                        <form action="">
                            <div class="row">
                            
                                <div class="col-md-6">
                                    <div class="from-ground">
                                        <label for="">ລະຫັດສີນຄ້າ</label>
                                     <input type="textc"class="form-control"placeholder="ປ້ອນລະຫັດສີນຄ້າ"id="pro_id">
                                    </div>
                                    <div class="from-ground">
                                        <label for="">ຊື່ສີນຄ້າ</label>
                                     <input type="textc"class="form-control"placeholder="ປ້ອນຊື່ສີນຄ້າ"id="pro_name"readonly>
                                    </div>
                                    <div class="from-ground">
                                        <label for="">ຈຳນວນສີນຄ້າ</label>
                                     <input type="textc"class="form-control"placeholder="ປ້ອນຈຳນວນສີນຄ້າ"id="r_qty">
                                    </div>
                                    
                                    
                                </div>
                                <div class="col-md-6">
                                    <div class="from-ground">
                                        <label for="">ລາຄາຊື້</label>
                                     <input type="textc"class="form-control"placeholder="ປ້ອນລາຄາຊື້"id="r_bprice">
                                    </div>

                                    <div class="from-ground">
                                        <label for="">ເງີນລວມ</label>
                                     <input type="textc"class="form-control"placeholder="ປ້ອນເງີນລວມ"id="r_amount"readonly>
                                    </div>
                                  
                                    <div class="from-ground">
                                        <label for="">ໝາຍເຫດ</label>
                                     <input type="textc"class="form-control"placeholder="ໝາຍເຫດ/ບໍ່ບັງຄັດ"id="remark">
                                    </div>
                                </div>
                                <div class="from-group text-center mt-3">
                                    <button
                                            type="button"
                                            class="btn btn-outline-primary submit">
                                            <i class="fas fa-save"></i> ບັນທຶກ
                                    </button>
                                    <button type="reset" class="btn btn-outline-danger">
                                            <i class="fas fa-sync-alt fa-spin"></i> ຍົກເລີກ
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer">
                        <div class="a">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>