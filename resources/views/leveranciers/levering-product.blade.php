@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
</head>
<body>
    <div class="container d-flex justify-content-center mt-4">
        <div class="col-md-6">

            <h1>{{ $title }}</h1>
            <h5 class="text-muted">{{ $leverancier->Naam }} &mdash; {{ $productNaam }}</h5>
            <hr>

            @if (isset($error))
                <div class="alert alert-danger">{{ $error }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('leverancier.opslaanLevering', [$leverancierId, $productId]) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="aantal" class="form-label">Aantal <span class="text-danger">*</span></label>
                    <input type="number" name="aantal" id="aantal"
                           class="form-control @error('aantal') is-invalid @enderror"
                           value="{{ old('aantal') }}" min="1" required>
                    @error('aantal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="datum_eerstvolgende_levering" class="form-label">Datum eerstvolgende levering <span class="text-danger">*</span></label>
                    <input type="date" name="datum_eerstvolgende_levering" id="datum_eerstvolgende_levering"
                           class="form-control @error('datum_eerstvolgende_levering') is-invalid @enderror"
                           value="{{ old('datum_eerstvolgende_levering') }}" required>
                    @error('datum_eerstvolgende_levering')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Opslaan</button>
                <a href="{{ route('leverancier.toonProducten', $leverancierId) }}" class="btn btn-secondary ms-2">Annuleren</a>
            </form>

        </div>
    </div>
</body>
</html>