<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Programme - {{ $filiere->nom }}</title>
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4F46E5; padding-bottom: 10px; }
        .semestre { margin-top: 20px; background: #f9fafb; padding: 10px; border-left: 4px solid #4F46E5; }
        h3 { color: #4F46E5; }
        ul { list-style-type: square; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $filiere->etablissement->nom }}</h1>
        <h2>Filière : {{ $filiere->nom }}</h2>
    </div>

    <div>
        <h3>Structure du Programme</h3>
        @foreach($programme as $semestre => $modules)
            <div class="semestre">
                <strong>{{ $semestre }}</strong>
                <ul>
                    @foreach($modules as $module)
                        <li>{{ $module }}</li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</body>
</html>