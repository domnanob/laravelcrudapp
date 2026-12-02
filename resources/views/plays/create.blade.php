<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Create Play</h1>
    <form action="{{ route('plays.store') }}" method="POST">
        @csrf
        <label for="player_id">Player ID:</label>
        <select name="player_id" id="player_id" required>
            <option value="" disabled selected>Select a player</option>
            @foreach ($players as $player)
                <option value="{{ $player->id }}">{{ $player->name }}</option>
            @endforeach
        </select>
        <br>
        <label for="kills">Kills:</label>
        <input type="number" name="kills" id="kills" required>
        <br>
        <label for="deaths">Deaths:</label>
        <input type="number" name="deaths" id="deaths" required>
        <br>
        <label for="assists">Assists:</label>
        <input type="number" name="assists" id="assists" required>
        <br>
        <button type="submit">Create</button>
    </form>
    <a href="{{ route('plays.index') }}">Back to Plays</a>
</body>
</html>