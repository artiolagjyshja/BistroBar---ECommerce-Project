<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>PayPal Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .paypal-header {
            background-color: #003087; /* PayPal Blue */
            color: white;
            padding: 15px 0;
        }
        .balance-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .activity-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            margin-top: 20px;
        }
        .activity-header {
            padding: 15px 20px;
            border-bottom: 1px solid #e0e0e0;
            font-weight: bold;
            font-size: 1.1rem;
        }
        .activity-item {
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .activity-item:last-child {
            border-bottom: none;
        }
        .icon-circle {
            width: 40px;
            height: 40px;
            background-color: #f0f0f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #003087;
        }
    </style>
</head>
<body class="bg-light">

    <!-- PayPal Header -->
    <div class="paypal-header">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-4">
                <span class="fs-4 fw-bold"><i>PayPal</i></span> <!-- Logo simulation -->
                <a href="{{ route('home') }}" class="text-white text-decoration-none">Home</a>
                <a href="#" class="text-white text-decoration-none">Send and Request</a>
                <a href="#" class="text-white text-decoration-none">Wallet</a>
                <a href="#" class="text-white text-decoration-none">Activity</a>
                <a href="#" class="text-white text-decoration-none">Help</a>
            </div>
            <div>
                <i class="fas fa-cog text-white"></i>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-white text-decoration-none ms-3">LOG OUT</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success shadow-sm">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <!-- Left Column: Balance -->
            <div class="col-md-4">
                <div class="balance-card">
                    <div class="d-flex justify-content-between">
                        <h5 class="fw-bold">PayPal balance</h5>
                        <i class="fas fa-ellipsis-v text-muted"></i>
                    </div>
                    <div class="display-5 fw-normal mt-3">0.00 EUR</div>
                    <div class="text-muted mb-3">Available</div>
                    <button class="btn btn-outline-primary rounded-pill px-4">Transfer Funds</button>
                    <div class="mt-3 text-muted small">
                         Wallet ID: {{ Auth::guard('klient')->user()->email ?? 'user@example.com' }}
                    </div>
                </div>
            </div>

            <!-- Right Column: Recent Activity -->
            <div class="col-md-8">
                <div class="activity-card">
                    <div class="activity-header">
                        Recent activity
                    </div>
                    <div class="p-3">
                         <p class="text-muted">See when money comes in, and when it goes out. You'll find your recent PayPal activity here.</p>
                         
                         @if(isset($porosite) && count($porosite) > 0)
                            <div class="list-group list-group-flush">
                                @foreach($porosite as $p)
                                    <div class="activity-item">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="icon-circle">
                                                <i class="fas fa-shopping-bag"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">Order Payment to Restoranti Ynë</div>
                                                <div class="text-muted small">{{ \Carbon\Carbon::parse($p->dateKrijimi)->format('M d • H:i') }}</div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-bold fs-5">-{{ number_format($p->totali / 100, 2) }} EUR</div> <!-- Displaying converted logic for consistency with view -->
                                            <div class="text-success small">Completed</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                         @else
                            <div class="text-center py-4 text-muted">
                                No recent transactions.
                            </div>
                         @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
