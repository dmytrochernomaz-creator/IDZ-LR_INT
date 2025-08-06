<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Розклад для аудиторії</title>
     <style>
         table {
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php
    include 'connection.php';
    
    if (isset($_GET['auditorium'])) {
        $auditorium = $_GET['auditorium'];
        
        echo "<h1>Розклад для аудиторії " . $auditorium . "</h1>";
        
		$query = "SELECT DISTINCT l.week_day, l.lesson_number, l.disciple, t.name, l.type, g.title as group_title
				  FROM lesson l
				  JOIN lesson_teacher lt ON l.ID_Lesson = lt.FID_Lesson1
				  JOIN teacher t ON lt.FID_Teacher = t.ID_Teacher
				  JOIN lesson_groups lg ON l.ID_Lesson = lg.FID_Lesson2
				  JOIN groups g ON lg.FID_Groups = g.ID_Groups
				  WHERE l.auditorium = :auditorium
				  ORDER BY 
					CASE l.week_day
						WHEN 'Monday' THEN 1
						WHEN 'Tuesday' THEN 2
						WHEN 'Wednesday' THEN 3
						WHEN 'Thursday' THEN 4
						WHEN 'Friday' THEN 5
						WHEN 'Saturday' THEN 6
						WHEN 'Sunday' THEN 7
					END,
					l.lesson_number";
        
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(':auditorium', $auditorium);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            echo "<table >";
            echo "<tr>
                    <th>День тижня</th>
                    <th>Номер пари</th>
                    <th>Предмет</th>
                    <th>Викладач</th>
                    <th>Група</th>
                    <th>Тип заняття</th>
                  </tr>";
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . $row['week_day'] . "</td>";
                echo "<td>" . $row['lesson_number'] . "</td>";
                echo "<td>" . $row['disciple'] . "</td>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['group_title'] . "</td>";
                echo "<td>" . $row['type'] . "</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        } else {
            echo "<p>Розклад для цієї аудиторії не знайдено.</p>";
        }
    } else {
        echo "<p>Не вказано аудиторію.</p>";
    }
    ?>
    
    <a href="index.php">Повернутися на головну</a>
</body>
</html>