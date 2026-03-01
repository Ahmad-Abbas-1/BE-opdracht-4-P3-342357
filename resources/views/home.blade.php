@vite(['resources/css/app.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jamin - Homepagina</title>
</head>
<body>
    <div class="container mt-5">
        <h1>Homepagina</h1>
        <hr>
        <ul class="list-group mt-3" style="max-width: 300px;">
            <li class="list-group-item">
                <a href="{{ route('allergeen.overzicht') }}">Overzicht Allergenen</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('allergeen.index') }}">Beheer Allergenen</a>
            </li>
            <li class="list-group-item">
                <a href="{{ route('leverancier.index') }}">Overzicht Leveranciers</a>
            </li>
        </ul>
    </div>
</body>
</html>