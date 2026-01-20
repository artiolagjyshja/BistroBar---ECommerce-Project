<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Pagesa PayPal - Shporta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            @if ($errors->any())
                <div class="alert alert-danger shadow-sm mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 text-center">Konfirmimi i Pagesës për Shportën</h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info text-center mb-4">
                        <strong>Totali për tu paguar:</strong> <span class="fs-4">{{ number_format($total, 2) }} LEK</span>
                    </div>

                    <form action="{{ route('porosit.cart.konfirmo') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Numri i Kartës (16 shifra)</label>
                            <input type="text" name="nr_kartes" class="form-control" 
                                   placeholder="0000111122223333" 
                                   value="{{ old('nr_kartes') }}" required>
                            <small class="text-muted">Shënim: Duhen saktësisht 16 numra.</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">PIN</label>
                            <input type="password" name="pin" class="form-control" 
                                   maxlength="4" placeholder="****" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Konfirmo Pagesën</button>
                            <a href="{{ route('cart.index') }}" class="btn btn-link text-muted">Kthehu te Shporta</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
