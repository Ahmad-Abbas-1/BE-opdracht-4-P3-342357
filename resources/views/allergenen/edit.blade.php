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
            <hr>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-warning">{{ session('error') }}</div>
            @endif

            <form action="{{ route('allergeen.update', $allergeen->Id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Naam <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $allergeen->Naam) }}" maxlength="50" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="omschrijving" class="form-label">Omschrijving <span class="text-danger">*</span></label>
                    <textarea name="omschrijving" id="omschrijving"
                              class="form-control @error('omschrijving') is-invalid @enderror"
                              rows="3" maxlength="255" required>{{ old('omschrijving', $allergeen->Omschrijving) }}</textarea>
                    @error('omschrijving')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">Opslaan</button>
                <a href="{{ route('allergeen.index') }}" class="btn btn-secondary ms-2">Annuleren</a>
            </form>

        </div>
    </div>
</body>
</html>