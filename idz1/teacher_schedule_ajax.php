<?php
include 'connection.php';

if (isset($_GET['teacher_id'])) {
    $teacher_id = $_GET['teacher_id'];
    
    $stmt = $pdo->prepare("SELECT name FROM teacher WHERE ID_Teacher = :teacher_id");
    $stmt->bindValue(':teacher_id', $teacher_id);
    $stmt->execute();
    $teacher = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $query = "SELECT DISTINCT l.week_day, l.lesson_number, l.auditorium, l.disciple, l.type, g.title as group_title
              FROM lesson l
              JOIN lesson_teacher lt ON l.ID_Lesson = lt.FID_Lesson1
              JOIN lesson_groups lg ON l.ID_Lesson = lg.FID_Lesson2
              JOIN groups g ON lg.FID_Groups = g.ID_Groups
              WHERE lt.FID_Teacher = :teacher_id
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
    $stmt->bindValue(':teacher_id', $teacher_id);
    $stmt->execute();
    
    header('Content-Type: text/xml');
    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<schedule>';
    echo '<teacher name="' . htmlspecialchars($teacher['name']) . '">';
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo '<lesson>';
        foreach ($row as $key => $value) {
            echo '<' . $key . '>' . htmlspecialchars($value) . '</' . $key . '>';
        }
        echo '</lesson>';
    }
    
    echo '</teacher>';
    echo '</schedule>';
} else {
    header('Content-Type: text/xml');
    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<schedule><error>Не вказано ID викладача</error></schedule>';
}