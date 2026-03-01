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

            <form method="GET" action="{{ route('allergeen.overzicht') }}" class="row g-2 align-items-center mb-4">
                <div class="col-auto">
                    <label for="allergeen_id" class="col-form-label fw-semibold">Allergeen:</label>
                </div>
                <div class="col-auto">
                    <select name="allergeen_id" id="allergeen_id" class="form-select">
                        <option value="">-- Alle allergenen --</option>
                        @foreach ($allergenen as $allergeen)
                            <option value="{{ $allergeen->Id }}"
                                {{ (string)$geselecteerdAllergeenId === (string)$allergeen->Id ? 'selected' : '' }}>
                                {{ $allergeen->Naam }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Maak selectie
                    </button>
                </div>
                @if($geselecteerdAllergeenId)
                    <div class="col-auto">
                        <a href="{{ route('allergeen.overzicht') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Wis filter
                        </a>
                    </div>
                @endif
            </form>

            <table class="table table-striped table-bordered table-hover align-middle shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Naam Product</th>
                        <th>Naam Allergeen</th>
                        <th>Omschrijving</th>
                        <th class="text-center">Aantal Aanwezig</th>
                        <th class="text-center">Info</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($producten as $product)
                        <tr>
                            <td>{{ $product->ProductNaam }}</td>
                            <td>{{ $product->AllergeenNaam }}</td>
                            <td>{{ $product->AllergeenOmschrijving }}</td>
                            <td class="text-center">{{ $product->AantalAanwezig }}</td>
                            <td class="text-center">
                                <a href="{{ route('allergeen.leverancierInfo', $product->ProductId) }}"
                                   class="btn btn-info btn-sm"
                                   title="Toon leverancier informatie">
                                    <i class="fas fa-question-circle"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Geen producten met allergenen gevonden.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($lastPage > 1)
                <nav aria-label="Paginering">
                    <ul class="pagination">
                        <li class="page-item {{ $currentPage <= 1 ? 'disabled' : '' }}">
                            <a class="page-link"
                               href="{{ route('allergeen.overzicht', array_merge(request()->query(), ['page' => $currentPage - 1])) }}">
                                &laquo; Vorige
                            </a>
                        </li>

                        @for ($i = 1; $i <= $lastPage; $i++)
                            <li class="page-item {{ $currentPage === $i ? 'active' : '' }}">
                                <a class="page-link"
                                   href="{{ route('allergeen.overzicht', array_merge(request()->query(), ['page' => $i])) }}">
                                    {{ $i }}
                                </a>
                            </li>
                        @endfor

                        <li class="page-item {{ $currentPage >= $lastPage ? 'disabled' : '' }}">
                            <a class="page-link"
                               href="{{ route('allergeen.overzicht', array_merge(request()->query(), ['page' => $currentPage + 1])) }}">
                                Volgende &raquo;
                            </a>
                        </li>
                    </ul>
                </nav>
                <p class="text-muted small">
                    Pagina {{ $currentPage }} van {{ $lastPage }} ({{ $total }} resultaten, max. 4 per pagina)
                </p>
            @endif

            <a href="{{ route('home') }}" class="btn btn-secondary mt-2">
                <i class="fas fa-arrow-left"></i> Terug naar homepage
            </a>

        </div>
    </div>
</body>
</html>