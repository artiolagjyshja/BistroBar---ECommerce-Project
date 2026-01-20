<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #343a40; color: white; padding: 20px; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 10px; margin-bottom: 5px; border-radius: 5px; }
        .sidebar a:hover { background-color: #495057; }
        .card { border: none; shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar col-md-2">
        <h3 class="mb-4">Admin Panel</h3>
        <a href="{{ route('admin.dashboard') }}" class="fw-bold bg-secondary">📊 Dashboard</a>
        <a href="{{ route('admin.produkte.index') }}">📦 Menaxho Produktet</a>
        <a href="{{ route('admin.kategori.index') }}">📂 Menaxho Kategoritë</a>
        <a href="{{ route('magazina.index') }}">🏭 Magazina</a>
        <hr>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger w-100 mt-2">Dalja (Logout)</button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 p-4">
        <h2 class="mb-4">Mirëserdhe, Admin!</h2>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card p-3 bg-primary text-white">
                    <h5>Total Porosi</h5>
                    <p class="fs-4">{{ $porosite->count() }}</p>
                </div>
            </div>
            <!-- Mund të shtojmë statistika të tjera këtu -->
        </div>

        <div class="card p-4">
            <h4>Historiku i Porosive të Fundit</h4>
            <table class="table table-hover mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>ID Porosia</th>
                        <th>Klienti</th>
                        <th>Email</th>
                        <th>Data</th>
                        <th>Totali</th>
                        <th>Statusi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($porosite as $porosia)
                        <tr>
                            <td>#{{ $porosia->porosiID }}</td>
                            <td>{{ $porosia->emri }}</td>
                            <td>{{ $porosia->email }}</td>
                            <td>{{ $porosia->dataPorosise }}</td>
                            <td>{{ number_format($porosia->vleftaTotale, 2) }} LEK</td>
                            <td>
                                <span class="badge bg-{{ $porosia->statusi == 'perfunduar' ? 'success' : 'warning' }}">
                                    {{ ucfirst($porosia->statusi) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Nuk ka asnjë porosi të regjistruar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
