<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Update Plays</h1>
    <form action="{{ route('plays.update', $play->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="player_id">Player:</label>
        <select name="player_id" id="player_id" required>
            @foreach ($players as $player)
                <option value="{{ $player->id }}" {{ $play->player_id == $player->id ? 'selected' : '' }}>
                    {{ $player->name }}
                </option>
            @endforeach
        </select>
        <br>
        <label for="kills">Kills:</label>
        <input type="number" name="kills" id="kills" required value="{{ $play->kills }}">
        <br>
        <label for="deaths">Deaths:</label>
        <input type="number" name="deaths" id="deaths" required value="{{ $play->deaths }}">
        <br>
        <label for="assists">Assists:</label>
        <input type="number" name="assists" id="assists" required value="{{ $play->assists }}">
        <br>
        <button type="submit">Update</button>
    </form>
    <a href="{{ route('plays.index') }}">Back to Plays</a>
</body>
</html>