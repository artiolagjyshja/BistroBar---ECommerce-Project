<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verifiko Llogarinë</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4" style="max-width: 400px; width: 100%;">
    <h3 class="text-center text-danger mb-3">Llogaria e Bllokuar!</h3>
    <p class="text-muted text-center">
        Për shkak të tentativave të shumta të gabuara, llogaria juaj është bllokuar përkohësisht. 
        Kemi dërguar një kod verifikimi në emailin tuaj.
    </p>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('unlock.verify') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Kodi i Verifikimit</label>
            <input type="text" name="code" class="form-control text-center fs-4 letter-spacing-2" placeholder="123456" maxlength="6" required>
        </div>
        
        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Zhblloko Llogarinë</button>
        </div>
    </form>
    
    <div class="text-center mt-3">
        <a href="{{ route('login') }}" class="text-decoration-none">Kthehu te Login</a>
    </div>
</div>

</body>
</html>
