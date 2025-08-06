<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Розклад занять</title>
     <style>
        table {
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Розклад занять</h1>

    <?php include 'connection.php'; ?>

    <div>
        <h3>Розклад для групи:</h3>
        <select id="groupSelect">
            <?php
            $stmt = $pdo->query("SELECT ID_Groups, title FROM groups");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='" . $row['ID_Groups'] . "'>" . $row['title'] . "</option>";
            }
            ?>
        </select>
        <button id="showGroupSchedule">Показати розклад</button>
    </div>

    <div>
        <h3>Розклад для викладача:</h3>
        <select id="teacherSelect">
            <?php
            $stmt = $pdo->query("SELECT ID_Teacher, name FROM teacher");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='" . $row['ID_Teacher'] . "'>" . $row['name'] . "</option>";
            }
            ?>
        </select>
        <button id="showTeacherSchedule">Показати розклад</button>
    </div>

    <div>
        <h3>Розклад для аудиторії:</h3>
        <select id="auditoriumSelect">
            <?php
            $stmt = $pdo->query("SELECT DISTINCT auditorium FROM lesson");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='" . $row['auditorium'] . "'>" . $row['auditorium'] . "</option>";
            }
            ?>
        </select>
        <button id="showAuditoriumSchedule">Показати розклад</button>
    </div>

    <div id="result">
        <p>Оберіть дані для відображення розкладу.</p>
    </div>

    <script>
        document.getElementById('showGroupSchedule').addEventListener('click', function() {
            const groupId = document.getElementById('groupSelect').value;
            
            fetch('group_schedule_ajax.php?group_id=' + groupId)
                .then(response => response.json())
                .then(data => {
                    let html = '<h2>' + data.title + '</h2>';
                    
                    if (data.schedule.length > 0) {
                        html += '<table><tr><th>День тижня</th><th>Номер пари</th><th>Аудиторія</th><th>Предмет</th><th>Викладач</th><th>Тип заняття</th></tr>';
                        
                        data.schedule.forEach(lesson => {
                            html += '<tr>';
                            html += '<td>' + lesson.week_day + '</td>';
                            html += '<td>' + lesson.lesson_number + '</td>';
                            html += '<td>' + lesson.auditorium + '</td>';
                            html += '<td>' + lesson.disciple + '</td>';
                            html += '<td>' + lesson.name + '</td>';
                            html += '<td>' + lesson.type + '</td>';
                            html += '</tr>';
                        });
                        
                        html += '</table>';
                    } else {
                        html += '<p>Розклад для цієї групи не знайдено.</p>';
                    }
                    
                    document.getElementById('result').innerHTML = html;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('result').innerHTML = '<p>Помилка при завантаженні даних.</p>';
                });
        });

        document.getElementById('showTeacherSchedule').addEventListener('click', function() {
			const teacherId = document.getElementById('teacherSelect').value;
			const resultDiv = document.getElementById('result');
			resultDiv.innerHTML = '<p>Завантаження даних...</p>';
	
			const oldScript = document.getElementById('jsonp-script');
			if (oldScript) {
				oldScript.remove();
			}
			
			window.handleTeacherData = function(data) {
				let html = '<h2>Розклад для викладача ' + data.teacher + '</h2>';
				
				if (data.schedule && data.schedule.length > 0) {
					html += '<table><tr><th>День тижня</th><th>Номер пари</th><th>Аудиторія</th><th>Предмет</th><th>Група</th><th>Тип заняття</th></tr>';
					
					data.schedule.forEach(lesson => {
						html += '<tr>';
						html += '<td>' + lesson.week_day + '</td>';
						html += '<td>' + lesson.lesson_number + '</td>';
						html += '<td>' + lesson.auditorium + '</td>';
						html += '<td>' + lesson.disciple + '</td>';
						html += '<td>' + lesson.group_title + '</td>';
						html += '<td>' + lesson.type + '</td>';
						html += '</tr>';
					});
					
					html += '</table>';
				} else {
					html += '<p>Розклад для цього викладача не знайдено.</p>';
				}
				
				resultDiv.innerHTML = html;
			};
			
			const script = document.createElement('script');
			script.id = 'jsonp-script';
			script.src = 'teacher_schedule_jsonp.php?teacher_id=' + teacherId + '&callback=handleTeacherData';
			document.body.appendChild(script);
		});

        document.getElementById('showAuditoriumSchedule').addEventListener('click', function() {
            const auditorium = document.getElementById('auditoriumSelect').value;
            const xhr = new XMLHttpRequest();
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById('result').innerHTML = xhr.responseText;
                }
            };
            
            xhr.open("GET", "auditorium_schedule_ajax.php?auditorium=" + auditorium, true);
            xhr.send();
        });
    </script>
</body>
</html>