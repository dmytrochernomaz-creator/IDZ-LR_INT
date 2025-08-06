<?php
include 'connection.php';

if (isset($_GET['teacher_id']) && isset($_GET['callback'])) {
    $teacher_id = $_GET['teacher_id'];
    $callback = $_GET['callback'];
 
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
    
    $result = [
        'teacher' => $teacher['name'],
        'schedule' => $stmt->fetchAll(PDO::FETCH_ASSOC)
    ];
    
    header('Content-Type: application/javascript');
    
    echo htmlspecialchars($callback) . '(' . json_encode($result) . ');';
} else {
    header('Content-Type: application/javascript');

    if (isset($_GET['callback'])) {
        echo htmlspecialchars($_GET['callback']) . '(' . json_encode(['error' => 'Не вказано ID викладача']) . ');';
    } else {
        echo 'console.error("Не вказано callback-функцію і ID викладача");';
    }
}
?>