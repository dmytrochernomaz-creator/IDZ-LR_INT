<?php
include 'connection.php';

if (isset($_GET['group_id'])) {
    $group_id = $_GET['group_id'];
    
    $stmt = $pdo->prepare("SELECT title FROM groups WHERE ID_Groups = :group_id");
    $stmt->bindValue(':group_id', $group_id);
    $stmt->execute();
    $group = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $query = "SELECT DISTINCT l.week_day, l.lesson_number, l.auditorium, l.disciple, t.name, l.type 
              FROM lesson l
              JOIN lesson_groups lg ON l.ID_Lesson = lg.FID_Lesson2
              JOIN lesson_teacher lt ON l.ID_Lesson = lt.FID_Lesson1
              JOIN teacher t ON lt.FID_Teacher = t.ID_Teacher
              WHERE lg.FID_Groups = :group_id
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
    $stmt->bindValue(':group_id', $group_id);
    $stmt->execute();
    
    $result = [
        'title' => 'Розклад для групи ' . $group['title'],
        'schedule' => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ];
    
    header('Content-Type: application/json');
    echo json_encode($result);
} else {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Не вказано ID групи']);
}