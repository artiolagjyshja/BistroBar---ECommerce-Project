<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Pagesa me PayPal - Shporta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- PayPal SDK -->
    <script src="https://www.paypal.com/sdk/js?client-id=AbJvB5-UttTvA5RK2Z9GespC-luGTBsmqRXPPiTW2J8hZP7D1-PA09d_zQiI_zB4UlS2rg8Cryuf1_WR&currency=EUR"></script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 text-center">Konfirmo Pagesën</h5>
                </div>
                <div class="card-body p-4 text-center">
                    <p class="text-muted">Totali për të paguar:</p>
                    <h2 class="text-primary fw-bold mb-4">{{ number_format($total, 2) }} LEK</h2>
                    
                    <!-- Container for PayPal Button -->
                    <div id="paypal-button-container"></div>
                    
                    <div id="message" class="mt-3"></div>

                    <a href="{{ route('cart.index') }}" class="btn btn-link text-muted mt-3">Anulo dhe kthehu te Shporta</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Konvertimi i LEK ne EUR (perafrim ose fiks per testim, pasi PayPal Sandbox shpesh kerkon currency kryesore)
    // Supozojme 1 EUR = 100 LEK per thjeshtesi ne testim, ose dergojme vleren sic eshte nese configurohet backend.
    // Ketu po marrim vleren absolute sic eshte.
    const totalAmount = "{{ round($total / 100, 2) }}"; // Konvertim i thjeshtem ne EUR per te evituar errore te valuesh large, ose perdor 1 LEK = 0.01 EUR

    paypal.Buttons({
        // Sets up the transaction when a payment button is clicked
        createOrder: (data, actions) => {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: totalAmount 
                    }
                }]
            });
        },
        // Finalize the transaction after payer approval
        onApprove: (data, actions) => {
            return actions.order.capture().then(function(orderData) {
                // Successful capture! For dev/demo purposes:
                console.log('Capture result', orderData, JSON.stringify(orderData, null, 2));
                
                // Show a success message within this page, e.g.
                const element = document.getElementById('paypal-button-container');
                element.innerHTML = '<h3>Po procesohet...</h3>';

                // Call your server to save the transaction
                fetch("{{ route('porosit.cart.konfirmo') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        orderID: orderData.id,
                        paymentSource: 'paypal',
                        details: orderData
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        window.location.href = data.redirect_url;
                    } else {
                        alert("Gabim gjatë ruajtjes në sistem!");
                    }
                });
            });
        },
        onError: function (err) {
            console.error(err);
            alert("Ndodhi një gabim gjatë pagesës me PayPal.");
        }
    }).render('#paypal-button-container');
</script>

</body>
</html>
