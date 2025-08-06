<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Розклад занять</title>
</head>
<body>
    <h1>Розклад занять</h1>

    <?php include 'connection.php'; ?>

    <form action="group_schedule.php" method="get">
        <h3>Розклад для групи:</h3>
        <select name="group_id">
            <?php
            $stmt = $pdo->query("SELECT ID_Groups, title FROM groups");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='" . $row['ID_Groups'] . "'>" . $row['title'] . "</option>";
            }
            ?>
        </select>
        <input type="submit" value="Показати розклад">
    </form>

    <form action="teacher_schedule.php" method="get">
        <h3>Розклад для викладача:</h3>
        <select name="teacher_id">
            <?php
            $stmt = $pdo->query("SELECT ID_Teacher, name FROM teacher");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='" . $row['ID_Teacher'] . "'>" . $row['name'] . "</option>";
            }
            ?>
        </select>
        <input type="submit" value="Показати розклад">
    </form>

    <form action="auditorium_schedule.php" method="get">
        <h3>Розклад для аудиторії:</h3>
        <select name="auditorium">
            <?php
            $stmt = $pdo->query("SELECT DISTINCT auditorium FROM lesson");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='" . $row['auditorium'] . "'>" . $row['auditorium'] . "</option>";
            }
            ?>
        </select>
        <input type="submit" value="Показати розклад">
    </form>
</body>
</html>