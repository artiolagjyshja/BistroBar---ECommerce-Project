<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Historiku i Porosive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/home') }}">Restoranti Im</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/home') }}">Menuja</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">Historiku & Faturat</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <h3 class="mb-4"><i class="fas fa-file-invoice-dollar text-primary"></i> Historiku i Faturave Tuaja</h3>

        @if($porosite->isEmpty())
            <div class="alert alert-info">Nuk keni kryer asnjë porosi ende.</div>
        @else
            <div class="row">
                @foreach($porosite as $p)
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-muted">Fatura #{{ $p->porosiID }}</span>
                            <span class="badge bg-success">E Paguar</span>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Data:</span>
                                <span class="fw-bold">{{ \Carbon\Carbon::parse($p->dataPorosise)->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Adresa:</span>
                                <span>{{ $p->adresaDorezimit }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5">Totali:</span>
                                <span class="h4 text-primary">{{ number_format($p->totali, 2) }} €</span>
                            </div>
                        </div>
                        <div class="card-footer bg-light text-center">
                            <small class="text-muted">Gjeneruar automatikisht nga sistemi (Pika B.3)</small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

</body>
</html>