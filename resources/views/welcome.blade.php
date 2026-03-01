@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jamin - Homepagina</title>
</head>
<body>
    <div class="container d-flex justify-content-center mt-5">
        <div class="col-md-6">

            <h1 class="border-bottom pb-2 mb-4">Homepagina</h1>

            <ul class="list-group">
                <li class="list-group-item">
                    <a href="{{ route('allergenen.index') }}" class="text-decoration-none fs-5">
                        Overzicht Allergenen
                    </a>
                </li>

            </ul>

        </div>
    </div>
</body>
</html>