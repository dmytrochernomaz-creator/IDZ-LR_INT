<?php
require_once __DIR__ . '/vendor/autoload.php';
$client = new MongoDB\Client("mongodb://localhost:27017");
$db = $client->footballDB;
$teamsCollection = $db->teams;
$gamesCollection = $db->games;
$query_type = $_GET['query_type'] ?? '';
$title = '';
$results = [];
switch ($query_type) {
    case 'league_table':
        $league = $_GET['league'] ?? '';
        if (!empty($league)) {
            $results = $gamesCollection->find(['league' => $league])->toArray();
            $title = "Ігри в лізі: $league";
        }
        break;
    case 'team_players':
        $team = $_GET['team'] ?? '';
        if (!empty($team)) {
            $teamDoc = $teamsCollection->findOne(['name' => $team]);
            $results = $teamDoc ? $teamDoc['players'] : [];
            $title = "Гравці команди: $team";
        }
        break;
    case 'team_games':
        $team = $_GET['team_name'] ?? '';
        if (!empty($team)) {
            $results = $gamesCollection->find(['teams' => $team])->toArray();
            $title = "Ігри за участі: $team";
        }
        break;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .back { margin-top: 20px; display: inline-block; }
    </style>
</head>
<body>
    <h1><?= htmlspecialchars($title) ?></h1>
    <?php if ($query_type === 'team_players'): ?>
        <?php if (empty($results)): ?>
            <p>Гравців не знайдено.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($results as $player): ?>
                    <li><?= htmlspecialchars($player) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php else: ?>
        <?php if (empty($results)): ?>
            <p>Ігор не знайдено.</p>
        <?php else: ?>
            <table>
    <tr>
        <th>Дата</th>
        <th>Місце</th>
        <th>Команди</th>
        <th>Рахунок</th>
        <th>Переможець</th>
    </tr>
    <?php foreach ($results as $game): ?>
        <tr>
            <?php
            $date = $game['date'];
            if ($date instanceof \MongoDB\BSON\UTCDateTime) {
                $date = $date->toDateTime()->format('Y-m-d');
            }

            $teams = $game['teams'];
            if ($teams instanceof \MongoDB\Model\BSONArray) {
                $teams = $teams->getArrayCopy(); 
            }

            $score = $game['score'];
            if (is_array($score)) {
                $score = implode(':', $score);
            }
            ?>
            <td><?= htmlspecialchars($date) ?></td>
            <td><?= htmlspecialchars($game['place']) ?></td>
            <td><?= htmlspecialchars(implode(' vs ', $teams)) ?></td>
            <td><?= htmlspecialchars($score) ?></td>
            <td><?= htmlspecialchars($game['winner']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

        <?php endif; ?>
    <?php endif; ?>
    <a href="index.php" class="back">← Назад</a>
</body>
</html>