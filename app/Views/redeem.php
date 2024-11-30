<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Redeem Gift Card</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet"/>
      
   
</head>
<body>
    <div class="container">
    
    <button type="button" class="btn btn-success mt-2" data-toggle="modal" data-target="#giftModal">Redeem Your Gift Card</button>

       

    </div>
    
    <form action="" method="post">
        <div class="modal fade" id="giftModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <span class="fa fa-spinner fa-spin fa-3x"></span>
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Redeem Gift Card
                            </h5>
                           
                        <!--<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>-->
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <input type="text" class="form-control" maxlength ="19" id="card_no" name="card_no" placeholder="Enter card number" onchange ="ValidateGiftCardNumber()">
                            <input type="hidden" id="card_id" name="card_id" value=''>
                             <input type="hidden" id="balance_val" name="balance_val" value=''>
                        </div>
                        <div class="form-group text-center" id="redeem_btn_div" style="display:none;">
                            <button type="button" id="btnRedeem" class="btn btn-primary">Reedem</button>
                            
                        </div>
                        <hr>
                        <div id="payment_div">
                             <div class="form-row" >
                                <div class="form-group col-md-6" id="balance_div" style="display:none;">
                                    <p><strong>Balance : <span id="balance" class="pl-5"></span></strong></p>
                                </div>
                                <div class="form-group col-md-6 text-right">
                                    <p class="" id="spanErr"></p>
                                </div>
                            </div>
                            <div class="form-row" style="display:none;" id="cust_info_div">
                                <div class="form-group col-md-6">
                                    <label>Customer Number</label>
                                    <input type="text" class="form-control" id="customer_no" name="customer_no">
                                </div>
                                <div class="form-group col-md-6 mt-4">
                                    <button type="submit" id="payment_btn" class="btn btn-primary">Apply Payment</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
   
<script src="./js/jquery.min.js"></script>
<script src="./js/bootstrap.bundle.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
<script>
    let loader_html = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>Loading...';
    
    function ValidateGiftCardNumber(){
        $('#redeem_btn_div').css("display","none");
        $('#balance_div').css("display","none");
        //$('#payment_div').css("display","none");
         $('#card_id').val('');
        $('#card_no').val($("#card_no").val().toUpperCase());
        var card_no = $("#card_no").val();
        var giftCardRegx = /^(?:[A-Z0-9]{4}-){3}[A-Z0-9]{4}$/;
        var spanErr = spanErrClass = card_id='';
        var balance =  0.00;
        if(card_no!='' ){
            if (giftCardRegx.test(card_no) === false){
                spanErrClass = "text-danger";
                spanErr = "The card is invalid";
            }else{ 
                if(card_no.length==19){
                     $.ajax({
                       url: '<?= base_url('/validateGiftCard')?>',
                       type: 'POST',
                       async:false,
                       data: {
                            card_no: card_no,
                        },
                       success: function(response) {
                            var result = JSON.parse(response);
                            status=result['status'];
                            balance = result['balance'];
                            card_id = result['card_id'];
                       }
                    });
                    if(status==0){
                        //$('#payment_div').css("display","");
                        spanErr = 'The card is valid';
                        spanErrClass = "text-success";
                        $('#redeem_btn_div').css("display","");
                        $('#card_id').val(card_id);
                    }else{
                        spanErr = 'The card is invalid';
                        spanErrClass = "text-danger";
                    }
                   //if(balance!='0.00'){
                        $('#balance_div').css("display","");
                        $('#balance').html('$ '+ balance);
                        $('#balance_val').val(balance);
                    //}
                }
            } 
            $('#spanErr').addClass(spanErrClass);
            $('#spanErr').text(spanErr);
        }else{
             $('#spanErr').removeClass();
            $('#spanErr').text('');
        }
    }

        $("#btnRedeem").click(function(){
            var card_id = $('#card_id').val();
            $.ajax({
               url: '<?= base_url('/updateBalance')?>',
               type: 'POST',
               data: {
                    card_id: card_id,
                },
                beforeSend: function() {
                   $("#btnRedeem").html('');
                   $("#btnRedeem").html(loader_html)
                },
               success: function(response) {
                    var result = JSON.parse(response);
                    if(result['status']==0){
                        toastr.success('Gift card is Redeemed','Success');
                        $('#cust_info_div').css('display','');

                    }else{
                        toastr.error('Something went wrong ...Please try again','error');
                    }
               },
                complete: function() {
                    $('#btnRedeem').html('Redeem');
                    $('#giftModal').modal('show');
                },
           });
        }); 
    //});
    $('form').submit(function(e) {
        debugger;
        e.preventDefault();
       var customer_no = $("#customer_no").val();
       var card_no = $("#card_no").val();
       var balance = $("#balance_val").val();
       if(customer_no!='' && card_no!='' && balance!='0.00'){
            $.ajax({
               url: '<?= base_url('/savePayment')?>',
               type: 'POST',
               data: {
                    customer_no: customer_no, 
                    card_no: card_no,
                    balance:balance
                },
                beforeSend: function() {
                   $("#payment_btn").html('');
                   $("#payment_btn").html(loader_html)
                },
               success: function(response) {
                debugger
                    var result = JSON.parse(response);
                    if(result['status']==0){
                        toastr.success('Payment successful','Success');
                    }else{
                        toastr.error('Something went wrong ...Please try again','error');
                    }
               },
                complete: function() {
                    $('#payment_btn').html('Apply Payment');
                     $('#giftModal').modal('show');
                }
            });
        }
    });
</script>
</body>
</html>