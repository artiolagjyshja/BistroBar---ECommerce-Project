<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edito Produkt - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Edito Produktin</h4>
                    <a href="{{ route('admin.produkte.index') }}" class="btn btn-light btn-sm">Kthehu</a>
                </div>
                <div class="card-body">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.produkte.update', $produkti->produktID) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="emer" class="form-label">Emri i Produktit</label>
                            <input type="text" class="form-control" id="emer" name="emer" value="{{ old('emer', $produkti->emer) }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cmimi" class="form-label">Çmimi (LEK)</label>
                                <input type="number" step="0.01" class="form-control" id="cmimi" name="cmimi" value="{{ old('cmimi', $produkti->cmimi) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sasia" class="form-label">Sasia në Stok</label>
                                <input type="number" class="form-control" id="sasia" name="sasia" value="{{ old('sasia', $produkti->sasia) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="kategoriID" class="form-label">ID Kategoria</label>
                            <input type="number" class="form-control" id="kategoriID" name="kategoriID" value="{{ old('kategoriID', $produkti->kategoriID) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="pershkrim" class="form-label">Përshkrimi</label>
                            <textarea class="form-control" id="pershkrim" name="pershkrim" rows="3">{{ old('pershkrim', $produkti->pershkrim) }}</textarea>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="aktiv" id="aktiv" value="1" {{ old('aktiv', $produkti->aktiv) ? 'checked' : '' }}>
                            <label class="form-check-label" for="aktiv">
                                Produkti Aktiv
                            </label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning">Përditëso Produktin</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
