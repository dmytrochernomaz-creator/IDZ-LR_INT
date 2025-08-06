<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Футбольний чемпіонат</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        form {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        label, select, input { display: block; margin-bottom: 10px; }
        button { padding: 5px 10px; }
    </style>
</head>
<body>
    <h1>Футбольний чемпіонат</h1>
    <form action="results.php" method="get">
        <h3>Таблиця чемпіонату за лігою:</h3>
        <input type="hidden" name="query_type" value="league_table">
        <label for="league">Ліга:</label>
        <select name="league" id="league">
            <option value="Premier League">Premier League</option>
        </select>
        <button type="submit">Показати</button>
    </form>

    <form action="results.php" method="get">
        <h3>Список гравців команди:</h3>
        <input type="hidden" name="query_type" value="team_players">
        <label for="team">Команда:</label>
        <select name="team" id="team">
            <option value="FC Dynamo">FC Dynamo</option>
            <option value="FC Shakhtar">FC Shakhtar</option>
            <option value="FC Lviv">FC Lviv</option>
            <option value="FC Zorya">FC Zorya</option>
        </select>
        <button type="submit">Показати</button>
    </form>

    <form action="results.php" method="get">
        <h3>Ігри за участі команди:</h3>
        <input type="hidden" name="query_type" value="team_games">
        <label for="team_games">Команда:</label>
        <select name="team_name" id="team_games">
            <option value="FC Dynamo">FC Dynamo</option>
            <option value="FC Shakhtar">FC Shakhtar</option>
            <option value="FC Lviv">FC Lviv</option>
            <option value="FC Zorya">FC Zorya</option>
        </select>
        <button type="submit">Показати</button>
    </form>
</body>
</html>
