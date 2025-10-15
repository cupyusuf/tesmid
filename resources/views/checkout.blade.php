<!doctype html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Checkout</title>
</head>
<body>
    <h1>Checkout</h1>

    <form id="checkout-form">
        <input type="hidden" name="product_id" value="1" />
        <input type="hidden" name="customer_id" value="1" />
        <label>Name: <input name="name" /></label><br>
        <label>Email: <input name="email" /></label><br>
        <label>Phone: <input name="phone_number" /></label><br>
        <label>Quantity: <input name="quantity" value="1" /></label><br>
        <label>Total Price: <input name="total_price" value="100000" /></label><br>
        <button type="button" id="pay-button">Pay</button>
    </form>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        document.getElementById('pay-button').addEventListener('click', async function () {
            const form = document.getElementById('checkout-form');
            const data = new FormData(form);
            const body = {};
            data.forEach((v,k)=> body[k]=v);

            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const res = await fetch('/checkout', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify(body)
            });

            const json = await res.json();
            const snapToken = json.snap_token;

            window.snap.pay(snapToken, {
                onSuccess: function(result){
                    alert('Payment success');
                },
                onPending: function(result){
                    alert('Payment pending');
                },
                onError: function(result){
                    alert('Payment error');
                }
            });
        });
    </script>
</body>
</html>
