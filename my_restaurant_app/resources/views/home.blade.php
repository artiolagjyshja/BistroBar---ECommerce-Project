<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Menuja e Restorantit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/home') }}">Restoranti Im</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/home') }}">Menuja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('porosite.historiku') }}">Historiku & Faturat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-warning fw-bold" href="{{ route('cart.index') }}">
                            <i class="fas fa-shopping-cart"></i> Shporta 
                            <span class="badge bg-danger rounded-pill">{{ count(session('cart', [])) }}</span>
                        </a>
                    </li>
                </ul>
                <form action="{{ route('logout') }}" method="POST" class="d-flex">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Dil (Logout)</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-2">
        <div class="d-flex justify-content-end gap-2 mb-4">
            {{-- Butoni vetëm për Adminin --}}
            @if(Auth::guard('klient')->user()->roli === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="btn btn-dark shadow-sm">
                    <i class="fas fa-user-shield"></i> Paneli i Adminit
                </a>
            @endif

            {{-- Butoni për Magazinierin ose Adminin --}}
            @if(in_array(Auth::guard('klient')->user()->roli, ['admin', 'magazinier']))
                <a href="{{ route('magazina.index') }}" class="btn btn-warning shadow-sm">
                    <i class="fas fa-warehouse"></i> Menaxho Magazinën
                </a>
            @endif
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('success') }} 
                <a href="{{ route('porosite.historiku') }}" class="btn btn-dark btn-sm ms-2">Shiko Faturën Tani</a>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <h2 class="mb-4">Menu</h2>
        
        <div class="row">
            @foreach($produktet as $p)
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">{{ $p->emer }}</h5>
                        <p class="text-muted">{{ $p->pershkrim }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 text-primary">{{ $p->cmimi }} €</span>
                            <span class="badge bg-secondary">Stoku: {{ $p->sasia }}</span>
                        </div>
                        
                        <div class="d-grid mb-2">
                             <a href="{{ route('cart.add', $p->produktID) }}" class="btn btn-primary">
                                <i class="fas fa-cart-plus"></i> Shto në Shportë
                             </a>
                        </div>
                        
                        <form action="{{ route('porosit.bej') }}" method="POST">
                            @csrf
                            <input type="hidden" name="produktID" value="{{ $p->produktID }}">
                            <div class="mt-3">
                                <label class="form-label small fw-bold">Zgjidh Mënyrën e Pagesës:</label>
                                <select name="metodaPageses" class="form-select form-select-sm" required>
                                    <option value="cash">Para në dorë (Cash)</option>
                                    <option value="paypal">PayPal (Simulim)</option>
                                </select>
                            </div>

                            <div class="mt-2">
                                <input type="text" name="adresaDorezimit" class="form-control form-control-sm" placeholder="Adresa e dërgimit" required>
                            </div>

                            <button type="submit" class="btn btn-success w-100 mt-3">Bli Tani</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>