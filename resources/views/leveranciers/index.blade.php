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
    <div class="container d-flex justify-content-center mt-4">
        <div class="col-md-10">

            <h1>{{ $title }}</h1>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" aria-label="sluiten" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <table class="table table-striped table-bordered table-hover mt-4 align-middle shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Naam Leverancier</th>
                        <th>Contactpersoon</th>
                        <th>Leveranciernummer</th>
                        <th>Mobiel</th>
                        <th class="text-center">Aantal Verschillende Producten</th>
                        <th class="text-center">Toon Producten</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leveranciers as $leverancier)
                        <tr>
                            <td>{{ $leverancier->Naam }}</td>
                            <td>{{ $leverancier->Contactpersoon }}</td>
                            <td>{{ $leverancier->Leveranciernummer }}</td>
                            <td>{{ $leverancier->Mobiel }}</td>
                            <td class="text-center">{{ $leverancier->AantalVerschillendeProducten }}</td>
                            <td class="text-center">
                                <a href="{{ route('leverancier.toonProducten', $leverancier->Id) }}"
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-box"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Geen leveranciers beschikbaar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <a href="{{ route('home') }}" class="btn btn-secondary mt-3">Terug naar homepage</a>

        </div>
    </div>
</body>
</html>