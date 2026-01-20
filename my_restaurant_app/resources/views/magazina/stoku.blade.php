<!DOCTYPE html>
<html lang="sq">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Paneli i Magazinës (Pika A.6)</h2>
            <div>
                @if(Auth::user()->roli === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary me-2">Kthehu te Dashboard</a>
                @else
                    <a href="{{ route('home') }}" class="btn btn-secondary me-2">Kthehu te Menuja</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">@csrf <button class="btn btn-danger">Dil</button></form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-striped card shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Produkti</th>
                    <th>Stoku Aktual</th>
                    <th>Shto Sasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produktet as $p)
                <tr>
                    <td>{{ $p->emer }}</td>
                    <td>
                        <span class="badge {{ $p->sasia < 5 ? 'bg-danger' : 'bg-success' }}">
                            {{ $p->sasia }} njësi
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('magazina.shto') }}" method="POST" class="d-flex gap-2">
                            @csrf
                            <input type="hidden" name="produktID" value="{{ $p->produktID }}">
                            <input type="number" name="sasia_re" class="form-control form-control-sm" style="width: 80px;" placeholder="Sasia">
                            <button type="submit" class="btn btn-primary btn-sm">Përditëso</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>