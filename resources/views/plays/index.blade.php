<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Players</h1>
    <p>Welcome to the players index page.</p>
    <table>
        <thead>
            <tr>
                <th>Player</th>
                <th>Kills</th>
                <th>Deaths</th>
                <th>Assists</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($plays as $play)
                <tr>
                    <td>{{ $play->player->name }}</td>
                    <td>{{ $play->kills }}</td>
                    <td>{{ $play->deaths }}</td>
                    <td>{{ $play->assists }}</td>
                    <td>
                        <a href="{{ route('plays.show', [$play, $play->player]) }}">View</a>
                        <a href="{{ route('plays.edit', $play) }}">Edit</a>
                        <form action="{{ route('plays.destroy', $play) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            <a href="{{ route('plays.create') }}">Create Play</a>
        </tbody>
    </table>
</body>
</html>