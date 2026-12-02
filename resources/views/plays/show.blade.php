<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Play Details</h1>
    <p><strong>Player:</strong> {{ $play->player->name }}</p>
    <p><strong>Kills:</strong> {{ $play->kills }}</p>
    <p><strong>Deaths:</strong> {{ $play->deaths }}</p>
    <p><strong>Assists:</strong> {{ $play->assists }}</p>
    <a href="{{ route('plays.index') }}">Back to Plays </a>


    <h2>Match History</h2>
    @foreach ($play->player->plays as $play)
        <h2>Play Details: {{ $play->id }}</h2>
        <p><strong>Kills:</strong> {{ $play->kills }}</p>
        <p><strong>Deaths:</strong> {{ $play->deaths }}</p>
        <p><strong>Assists:</strong> {{ $play->assists }}</p>
    @endforeach
</body>
</html>