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
        <div class="col-md-8">

            <h1>{{ $title }}</h1>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" aria-label="sluiten" data-bs-dismiss="alert"></button>
                </div>
                <meta http-equiv="refresh" content="3;url={{ route('allergeen.index') }}">
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" aria-label="sluiten" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <a href="{{ route('allergeen.create') }}" class="btn btn-primary my-3">Nieuwe Allergeen</a>

            <table class="table table-striped table-bordered align-middle shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>Naam</th>
                        <th>Omschrijving</th>
                        <th class="text-center">Wijzig</th>
                        <th class="text-center">Verwijder</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($allergenen as $allergeen)
                        <tr>
                            <td>{{ $allergeen->Naam }}</td>
                            <td>{{ $allergeen->Omschrijving }}</td>
                            <td class="text-center">
                                <a href="{{ route('allergeen.edit', $allergeen->Id) }}" class="btn btn-success btn-sm">Wijzig</a>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('allergeen.destroy', $allergeen->Id) }}" method="POST"
                                    onsubmit="return confirm('Weet je zeker dat je dit allergeen wilt verwijderen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Verwijderen</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Geen allergenen bekend.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <a href="{{ route('home') }}" class="btn btn-secondary">Terug naar homepage</a>

        </div>
    </div>
</body>
</html>