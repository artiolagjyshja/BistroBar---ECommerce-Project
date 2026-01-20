<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Shporta e Blerjeve</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">Restoranti Ynë</a>
        <div class="d-flex align-items-center">
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Vazhdo Blerjet</a>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4 text-center">Shporta e Blerjeve</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('cart') && count(session('cart')) > 0)
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover mb-0 text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Produkti</th>
                            <th>Çmimi</th>
                            <th>Sasia</th>
                            <th>Totali</th>
                            <th>Veprime</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(session('cart') as $id => $details)
                            <tr>
                                <td class="fw-bold">{{ $details['emer'] }}</td>
                                <td>{{ number_format($details['cmimi'], 2) }} LEK</td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        <a href="{{ route('cart.decrease', $id) }}" class="btn btn-sm btn-outline-secondary px-2">-</a>
                                        <span class="fw-bold">{{ $details['quantity'] }}</span>
                                        <a href="{{ route('cart.add', $id) }}" class="btn btn-sm btn-outline-secondary px-2">+</a>
                                    </div>
                                </td>
                                <td class="fw-bold text-primary">{{ number_format($details['cmimi'] * $details['quantity'], 2) }} LEK</td>
                                <td>
                                    <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger btn-sm">Hiq</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Totali:</td>
                            <td class="fw-bold text-success fs-5">{{ number_format($total, 2) }} LEK</td>
                            <td>
                                <a href="{{ route('cart.clear') }}" class="btn btn-warning btn-sm">Pastro</a>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end py-3">
                @if(Auth::guard('klient')->check())
                    <form action="{{ route('porosit.cart') }}" method="POST">
                        @csrf
                        <div class="mb-3 d-flex justify-content-end gap-3 align-items-center">
                             <div class="form-check">
                                 <input class="form-check-input" type="radio" name="metodaPageses" id="cash" value="cash" checked>
                                 <label class="form-check-label fw-bold" for="cash">
                                     Cash
                                 </label>
                             </div>
                             <div class="form-check">
                                 <input class="form-check-input" type="radio" name="metodaPageses" id="paypal" value="paypal">
                                 <label class="form-check-label fw-bold" for="paypal">
                                     PayPal
                                 </label>
                             </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                             <input type="text" name="adresa" class="form-control" placeholder="Adresa e dërgesës" required style="width: 250px;">
                             <button type="submit" class="btn btn-success btn-lg">Paguaj</button>
                        </div>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Hyni për të porositur</a>
                @endif
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <h4 class="text-muted">Shporta është bosh!</h4>
            <a href="{{ route('home') }}" class="btn btn-primary mt-3">Shiko Menunë</a>
        </div>
    @endif
</div>

</body>
</html>
