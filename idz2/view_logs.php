<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Логи AJAX запитів</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        th, td {
        
            padding: 8px;
            text-align: left;
        }
       
      
        .filter-section {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f8f9fa;
        }
        .coordinates {
            font-family: monospace;
            font-size: 12px;
        }
        .user-agent {
            max-width: 300px;
            word-wrap: break-word;
            font-size: 12px;
        }
        .stats {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #28a745;
            border-radius: 5px;
            background-color: #d4edda;
        }
        button {
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 5px;
        }
        button:hover {
            background-color: #0056b3;
        }
        select, input {
            padding: 5px;
            margin: 5px;
        }
    </style>
</head>
<body>
    <h1>Логи AJAX запитів</h1>
    
    <?php
    include 'connection.php';
    

    $whereConditions = [];
    $params = [];
    
    if (isset($_GET['request_type']) && !empty($_GET['request_type'])) {
        $whereConditions[] = "request_type = :request_type";
        $params[':request_type'] = $_GET['request_type'];
    }
    
    if (isset($_GET['date_from']) && !empty($_GET['date_from'])) {
        $whereConditions[] = "DATE(request_time) >= :date_from";
        $params[':date_from'] = $_GET['date_from'];
    }
    
    if (isset($_GET['date_to']) && !empty($_GET['date_to'])) {
        $whereConditions[] = "DATE(request_time) <= :date_to";
        $params[':date_to'] = $_GET['date_to'];
    }
    
    $whereClause = empty($whereConditions) ? '' : 'WHERE ' . implode(' AND ', $whereConditions);

    $statsQuery = "SELECT 
                    COUNT(*) as total_requests,
                    COUNT(CASE WHEN request_type = 'group' THEN 1 END) as group_requests,
                    COUNT(CASE WHEN request_type = 'teacher' THEN 1 END) as teacher_requests,
                    COUNT(CASE WHEN request_type = 'auditorium' THEN 1 END) as auditorium_requests,
                    COUNT(CASE WHEN latitude IS NOT NULL AND longitude IS NOT NULL THEN 1 END) as requests_with_location
                   FROM request_logs $whereClause";
    
    $statsStmt = $pdo->prepare($statsQuery);
    foreach ($params as $key => $value) {
        $statsStmt->bindValue($key, $value);
    }
    $statsStmt->execute();
    $stats = $statsStmt->fetch(PDO::FETCH_ASSOC);
    ?>

    <div class="filter-section">
        <h3>Фільтри</h3>
        <form method="GET">
            <label for="request_type">Тип запиту:</label>
            <select name="request_type" id="request_type">
                <option value="">Всі типи</option>
                <option value="group" <?= isset($_GET['request_type']) && $_GET['request_type'] == 'group' ? 'selected' : '' ?>>Група</option>
                <option value="teacher" <?= isset($_GET['request_type']) && $_GET['request_type'] == 'teacher' ? 'selected' : '' ?>>Викладач</option>
                <option value="auditorium" <?= isset($_GET['request_type']) && $_GET['request_type'] == 'auditorium' ? 'selected' : '' ?>>Аудиторія</option>
            </select>
            
            <label for="date_from">Дата від:</label>
            <input type="date" name="date_from" id="date_from" value="<?= $_GET['date_from'] ?? '' ?>">
            
            <label for="date_to">Дата до:</label>
            <input type="date" name="date_to" id="date_to" value="<?= $_GET['date_to'] ?? '' ?>">
            
            <button type="submit">Застосувати фільтр</button>
            <button type="button" onclick="window.location.href='view_logs.php'">Скинути</button>
        </form>
    </div>

    <div class="stats">
        <h3>Статистика</h3>
        <p><strong>Загальна кількість запитів:</strong> <?= $stats['total_requests'] ?></p>
        <p><strong>Запити розкладу груп:</strong> <?= $stats['group_requests'] ?></p>
        <p><strong>Запити розкладу викладачів:</strong> <?= $stats['teacher_requests'] ?></p>
        <p><strong>Запити розкладу аудиторій:</strong> <?= $stats['auditorium_requests'] ?></p>
        <p><strong>Запити з координатами:</strong> <?= $stats['requests_with_location'] ?></p>
    </div>

    <?php

    $query = "SELECT 
                ID_Log,
                request_time,
                request_type,
                request_parameter,
                latitude,
                longitude,
                user_agent,
                ip_address
              FROM request_logs 
              $whereClause
              ORDER BY request_time DESC
              LIMIT 100";
    
    $stmt = $pdo->prepare($query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Час запиту</th>
                <th>Тип</th>
                <th>Параметр</th>
                <th>Координати</th>
                <th>Браузер</th>
                <th>IP адреса</th>
              </tr>";
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $row['ID_Log'] . "</td>";
            echo "<td>" . $row['request_time'] . "</td>";
            echo "<td>" . ucfirst($row['request_type']) . "</td>";
            echo "<td>" . htmlspecialchars($row['request_parameter']) . "</td>";
            

            if ($row['latitude'] && $row['longitude']) {
                echo "<td class='coordinates'>" . 
                     number_format($row['latitude'], 6) . ", " . 
                     number_format($row['longitude'], 6) . 
                     "<br><small><a href='https://www.google.com/maps?q=" . 
                     $row['latitude'] . "," . $row['longitude'] . 
                     "' target='_blank'>Переглянути на карті</a></small></td>";
            } else {
                echo "<td>Не визначено</td>";
            }
            
            $userAgent = htmlspecialchars($row['user_agent']);
            $shortUserAgent = strlen($userAgent) > 50 ? substr($userAgent, 0, 50) . '...' : $userAgent;
            echo "<td class='user-agent' title='" . $userAgent . "'>" . $shortUserAgent . "</td>";
            
            echo "<td>" . $row['ip_address'] . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        if ($stmt->rowCount() >= 100) {
            echo "<p><em>Показано останні 100 записів. Використовуйте фільтри для більш точного пошуку.</em></p>";
        }
    } else {
        echo "<p>Логи не знайдено.</p>";
    }
    ?>

    <div style="margin-top: 30px;">
        <button onclick="window.location.href='index.php'">Назад до розкладу</button>
        <button onclick="window.location.href='export_logs.php'">Експорт логів (CSV)</button>
    </div>

</body>
</html>