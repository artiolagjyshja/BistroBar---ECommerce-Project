<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <title>Regjistrohuni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .card { width: 100%; max-width: 500px; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="card">
    <h3 class="text-center mb-4">Regjistrim i Ri</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                   <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Emri</label>
                <input type="text" name="emri" class="form-control" value="{{ old('emri') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Mbiemri</label>
                <input type="text" name="mbiemri" class="form-control" value="{{ old('mbiemri') }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label>Adresa</label>
            <input type="text" name="adresa" class="form-control" value="{{ old('adresa') }}" required>
        </div>

        <div class="mb-3">
            <label>Telefon</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Fjalëkalimi</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Konfirmo Fjalëkalimin</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
        </div>

        <div class="d-grid mt-3">
            <button type="submit" class="btn btn-primary">Regjistrohu</button>
        </div>
        
        <div class="text-center mt-3">
            <a href="{{ route('login') }}">Keni llogari? Hyni këtu.</a>
        </div>
    </form>
</div>

</body>
</html>
