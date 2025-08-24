<!DOCTYPE html>
<html>
<head>
    <title>Test Messages</title>
</head>
<body style="background: white; color: black; padding: 20px;">
    <h1>TEST MESSAGES PAGE</h1>
    <p>Si vous voyez cette page, le contrôleur fonctionne.</p>
    <p>Current time: {{ now() }}</p>
    <a href="{{ route('dashboard') }}">Retour au dashboard</a>
</body>
</html>
