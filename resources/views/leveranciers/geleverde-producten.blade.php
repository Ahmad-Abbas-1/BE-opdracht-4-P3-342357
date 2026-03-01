@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>{{ $title }}</title>
</head>
<body>
    <div class="container mt-4">
        <div class="col-md-10 mx-auto">

            <h1>{{ $title }}</h1>
            <h5 class="text-muted">Leverancier: {{ $leverancier->Naam }}</h5>
            <hr>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" aria-label="sluiten" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($geenProducten)
                <div class="alert alert-info">
                    Er zijn geen producten gevonden voor deze leverancier.
                </div>
            @else
                <table class="table table-striped table-bordered table-hover align-middle shadow-sm">
                    <thead class="table-dark">
                        <tr>
                            <th>Product</th>
                            <th>Barcode</th>
                            <th>Laatste Levering</th>
                            <th>Eerstvolgende Levering</th>
                            <th class="text-center">Totaal Geleverd</th>
                            <th class="text-center">Nieuwe Levering</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($producten as $product)
                            <tr>
                                <td>{{ $product->ProductNaam }}</td>
                                <td>{{ $product->Barcode }}</td>
                                <td>{{ $product->LaatsteLevering }}</td>
                                <td>{{ $product->EerstVolgendeLevering ?? '-' }}</td>
                                <td class="text-center">{{ $product->TotaalGeleverd }}</td>
                                <td class="text-center">
                                    <a href="{{ route('leverancier.nieuweLevering', [$leverancier->Id, $product->ProductId]) }}"
                                       class="btn btn-success btn-sm">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <a href="{{ route('leverancier.index') }}" class="btn btn-secondary mt-3">
                <i class="fas fa-arrow-left"></i> Terug naar leveranciers
            </a>

        </div>
    </div>
</body>
</html>