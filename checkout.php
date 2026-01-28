]'<script src="https://www.paypalobjects.com/api/checkout.js"></script>
<?php 
$total = 0;
    $qry = $conn->query("SELECT c.*,p.name,i.price,p.id as pid from `cart` c inner join `inventory` i on i.id=c.inventory_id inner join products p on p.id = i.product_id where c.client_id = ".$_settings->userdata('id'));
    while($row= $qry->fetch_assoc()):
        $total += $row['price'] * $row['quantity'];
    endwhile;

$name = $email = $phone = "";

$user_id = $_settings->userdata('id');

$query = $conn->query("SELECT * FROM `clients` WHERE id = $user_id");

if ($query->num_rows > 0) {
    while ($row = $query->fetch_assoc()) {
        $name = $row['firstname'] . " " . $row['lastname'];
        $email = $row['email'];
        $phone = $row['contact'];
    }
} else {
    echo "No client found with ID $user_id";
}
?>
<section class="py-5">
    <div class="container">
        <div class="card rounded-0">
            <div class="card-body"></div>
            <h3 class="text-center"><b>Checkout</b></h3>
            <hr class="border-dark">
            <form action="" id="place_order">
                <input type="hidden" id="amount" name="amount" value="<?php echo $total ?>">
                <input type="hidden" name="payment_method" value="cod">
                <input type="hidden" name="paid" value="0">
                <input type="hidden" id="name" name="name" value="<?php echo $name ?>">
                <input type="hidden" id="email" name="email" value="<?php echo $email ?>">
                <input type="hidden" id="phone" name="phone" value="<?php echo $phone ?>">
                <div class="row row-col-1 justify-content-center">
                    <div class="col-6">
                    <div class="form-group col mb-0">
                    <label for="" class="control-label">Order Type</label>
                    </div>
                    <div class="form-group d-flex pl-2">
                        <div class="custom-control custom-radio">
                          <input class="custom-control-input custom-control-input-primary" type="radio" id="customRadio4" name="order_type" value="1" checked="">
                          <label for="customRadio4" class="custom-control-label">For Delivery</label>
                        </div>
                        <div class="custom-control custom-radio ml-3">
                          <input class="custom-control-input custom-control-input-primary custom-control-input-outline" type="radio" id="customRadio5" name="order_type" value="2">
                          <label for="customRadio5" class="custom-control-label">For Pick up</label>
                        </div>
                      </div>
                        <div class="form-group col address-holder">
                            <label for="" class="control-label">Delivery Address</label>
                            <textarea id="" cols="30" rows="3" name="delivery_address" class="form-control" style="resize:none"><?php echo $_settings->userdata('default_delivery_address') ?></textarea>
                        </div>
                        <div class="col">
                            <span><h4><b>Total:</b> <?php echo number_format($total) ?></h4></span>
                        </div>
                        <hr>
                        <div class="col my-3">
                        <h4 class="text-muted">Payment Method</h4>
                            <div class="d-flex w-100 justify-content-between">
                                <button type="submit" class="btn btn-flat btn-dark">Cash on Delivery</button>
                                <p class="btn btn-flat btn-dark" id="pay-btn" onclick="makePayment()">Pay</p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<script>
function makePayment() {
    const amount = parseFloat(document.getElementById("amount").value);
    const email = document.getElementById("email").value;
    const phone = document.getElementById("phone").value;
    const name = document.getElementById("name").value;

    FlutterwaveCheckout({
        public_key: "FLWPUBK_TEST-5cad797b8ffcb0aeb91ea0a5517727f1-X",
        tx_ref: Date.now().toString(),
        amount: amount,
        currency: "NGN",
        payment_options: "card, mobilemoneyghana, ussd",
        customer: {
            email: email,
            phone_number: phone,
            name: name,
        },
        callback: function(response) {
            if (response.status === "successful") {
                payment_online();
                window.location.href = "http://localhost/mobile_store";
            } else {
                console.log("Payment was not successful");
            }
        },
        onclose: function() {
            console.log("Payment modal closed");
        }
    });
}

function payment_online(){
    $('[name="payment_method"]').val("Online Payment")
    $('[name="paid"]').val(1)
    $('#place_order').submit()
}
$(function(){
    $('[name="order_type"]').change(function(){
        if($(this).val() ==2){
            $('.address-holder').hide('slow')
        }else{
            $('.address-holder').show('slow')
        }
    })
    $('#place_order').submit(function(e){
        e.preventDefault()
        start_loader();
        $.ajax({
            url:'classes/Master.php?f=place_order',
            method:'POST',
            data:$(this).serialize(),
            dataType:"json",
            error:err=>{
                console.log(err)
                alert_toast("an error occured","error")
                end_loader();
            },
            success:function(resp){
                if(!!resp.status && resp.status == 'success'){
                    alert_toast("Order Successfully placed.","success")
                    setTimeout(function(){
                        location.replace('./')
                    },2000)
                }else{
                    console.log(resp)
                    alert_toast("an error occured","error")
                    end_loader();
                }
            }
        })
    })
})
</script>
<script src="https://checkout.flutterwave.com/v3.js"></script>