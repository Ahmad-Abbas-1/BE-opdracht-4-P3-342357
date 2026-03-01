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
            <hr>

            <p class="text-muted">Leverancier:</p>

            <table class="table table-bordered table-striped align-middle shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Naam Leverancier</th>
                        <th>Contactpersoon</th>
                        <th>Mobiel</th>
                        <th>Stad</th>
                        <th>Straat</th>
                        <th>Huisnummer</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $leverancier->LeverancierNaam }}</td>
                        <td>{{ $leverancier->Contactpersoon }}</td>
                        <td>{{ $leverancier->Mobiel }}</td>

                        @if ($heeftAdres)
                            {{-- Wireframe-03: address is known --}}
                            <td>{{ $leverancier->Stad }}</td>
                            <td>{{ $leverancier->Straat }}</td>
                            <td>{{ $leverancier->Huisnummer }}</td>
                        @else
                            {{-- Wireframe-04: no address data --}}
                            <td colspan="3" class="text-warning fw-semibold">
                                <i class="fas fa-exclamation-triangle"></i>
                                Er zijn geen adresgegevens bekend
                            </td>
                        @endif
                    </tr>
                </tbody>
            </table>

            <a href="{{ url()->previous() }}" class="btn btn-secondary mt-2">
                <i class="fas fa-arrow-left"></i> Terug
            </a>

        </div>
    </div>
</body>
</html>