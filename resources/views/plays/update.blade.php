<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Update Plays</h1>
    <form action="{{ route('plays.update', $play) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="player_id">Player ID:</label>
        <input type="number" name="player_id" id="player_id" value="{{ $play->player_id }}" required>
        <br>
        <label for="kills">Kills:</label>
        <input type="number" name="kills" id="kills" value="{{ $play->kills }}" required>
        <br>
        <label for="deaths">Deaths:</label>
        <input type="number" name="deaths" id="deaths" value="{{ $play->deaths }}" required>
        <br>
        <label for="assists">Assists:</label>
        <input type="number" name="assists" id="assists" value="{{ $play->assists }}" required>
        <br>
        <button type="submit">Update</button>
    </form>
    <a href="{{ route('plays.index') }}">Back to Plays</a>
</body>
</html>