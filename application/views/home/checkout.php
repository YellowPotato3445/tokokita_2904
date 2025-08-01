<!-- Midtrans Snap.js -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-TeSYs_Pv1SsUn7wh"></script>

<!-- Proceed to Checkout Button -->
<button id="pay-button" class="btn btn-primary">Proceed to Checkout</button>

<script type="text/javascript">
document.getElementById('pay-button').addEventListener('click', function () {
    snap.pay("<?= $snapToken ?>", {
        onSuccess: function(result){ 
            console.log("Payment Success", result);
            // TODO: redirect to success page or save order
        },
        onPending: function(result){ 
            console.log("Payment Pending", result);
        },
        onError: function(result){ 
            console.log("Payment Error", result);
        },
        onClose: function(){ 
            alert('You closed the popup without finishing the payment!');
        }
    });
});
</script>
