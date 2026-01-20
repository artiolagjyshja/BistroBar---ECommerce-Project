<!DOCTYPE html>
<html lang="sq">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container">
        <h2>Menaxhimi i Produkteve (Pika A.3)</h2>
        <a href="{{ route('admin.produkte.create') }}" class="btn btn-primary mb-3">Shto Produkt të Ri</a>
        
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Emri</th>
                    <th>Çmimi</th>
                    <th>Stoku</th>
                    <th>Veprime</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produktet as $p)
                <tr>
                    <td>{{ $p->emer }}</td>
                    <td>{{ $p->cmimi }} €</td>
                    <td>{{ $p->sasia }}</td>
                    <td>
                        <a href="{{ route('admin.produkte.edit', $p->produktID) }}" class="btn btn-warning btn-sm">Edito</a>
                        <form action="{{ route('admin.produkte.destroy', $p->produktID) }}" method="POST" style="display:inline-block;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Fshi</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>