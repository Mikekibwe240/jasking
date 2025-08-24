<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Test Vue Signalement</title>
</head>
<body style="background:#1e293b;color:#e2e8f0;font-family:sans-serif;">
    <h1>Test Vue Signalement</h1>
    <form method="POST" action="{{ route('waste-reports.store') }}">
        @csrf
        <input type="text" name="address" placeholder="Adresse" required>
        <button type="submit">Envoyer</button>
    </form>
    <p>Si tu vois ce formulaire, la vue fonctionne.</p>
</body>
</html>
