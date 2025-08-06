<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Розклад занять з логуванням</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .section {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        select {
            padding: 5px;
            margin: 5px;
        }
        button {
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        #locationStatus {
            margin: 10px 0;
            padding: 10px;
            border-radius: 4px;
            font-size: 14px;
        }
        .status-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status-warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
    </style>
</head>
<body>
    <h1>Розклад занять з системою логування</h1>

    <div id="locationStatus" class="status-warning">
        Визначення місцезнаходження...
    </div>

    <?php include 'connection.php'; ?>

    <div class="section">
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

    <div class="section">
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

    <div class="section">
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
        let userCoordinates = {
            latitude: null,
            longitude: null
        };

        function getUserLocation() {
            const statusDiv = document.getElementById('locationStatus');
            
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        userCoordinates.latitude = position.coords.latitude;
                        userCoordinates.longitude = position.coords.longitude;
                        statusDiv.textContent = `Координати: ${userCoordinates.latitude.toFixed(6)}, ${userCoordinates.longitude.toFixed(6)}`;
                        statusDiv.className = 'status-success';
                        console.log('Координати отримано:', userCoordinates);
                    },
                    function(error) {
                        let errorMessage = '';
                        switch(error.code) {
                            case error.PERMISSION_DENIED:
                                errorMessage = 'Доступ до геолокації заборонено користувачем';
                                break;
                            case error.POSITION_UNAVAILABLE:
                                errorMessage = 'Інформація про місцезнаходження недоступна';
                                break;
                            case error.TIMEOUT:
                                errorMessage = 'Час очікування геолокації вичерпано';
                                break;
                            default:
                                errorMessage = 'Невідома помилка при отриманні координат';
                                break;
                        }
                        statusDiv.textContent = errorMessage;
                        statusDiv.className = 'status-error';
                        console.error('Помилка геолокації:', error);
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 60000
                    }
                );
            } else {
                statusDiv.textContent = 'Геолокація не підтримується цим браузером';
                statusDiv.className = 'status-error';
            }
        }


        function logRequest(requestType, parameter) {
            const logData = {
                request_time: new Date().toISOString(),
                request_type: requestType,
                request_parameter: parameter,
                latitude: userCoordinates.latitude,
                longitude: userCoordinates.longitude
            };

            fetch('log_request.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(logData)
            })
            .then(response => response.json())
            .then(data => {
                console.log('Лог записано:', data);
            })
            .catch(error => {
                console.error('Помилка запису логу:', error);
            });
        }
        
        document.getElementById('showGroupSchedule').addEventListener('click', function() {
            const groupId = document.getElementById('groupSelect').value;
            
            logRequest('group', groupId);
            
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
            const xhr = new XMLHttpRequest();
        
            logRequest('teacher', teacherId);
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    const xmlDoc = xhr.responseXML;
                    const teacher = xmlDoc.getElementsByTagName("teacher")[0].getAttribute("name");
                    const lessons = xmlDoc.getElementsByTagName("lesson");
                    
                    let html = '<h2>Розклад для викладача ' + teacher + '</h2>';
                    
                    if (lessons.length > 0) {
                        html += '<table><tr><th>День тижня</th><th>Номер пари</th><th>Аудиторія</th><th>Предмет</th><th>Група</th><th>Тип заняття</th></tr>';
                        
                        for (let i = 0; i < lessons.length; i++) {
                            const lesson = lessons[i];
                            html += '<tr>';
                            html += '<td>' + lesson.getElementsByTagName("week_day")[0].textContent + '</td>';
                            html += '<td>' + lesson.getElementsByTagName("lesson_number")[0].textContent + '</td>';
                            html += '<td>' + lesson.getElementsByTagName("auditorium")[0].textContent + '</td>';
                            html += '<td>' + lesson.getElementsByTagName("disciple")[0].textContent + '</td>';
                            html += '<td>' + lesson.getElementsByTagName("group_title")[0].textContent + '</td>';
                            html += '<td>' + lesson.getElementsByTagName("type")[0].textContent + '</td>';
                            html += '</tr>';
                        }
                        
                        html += '</table>';
                    } else {
                        html += '<p>Розклад для цього викладача не знайдено.</p>';
                    }
                    
                    document.getElementById('result').innerHTML = html;
                }
            };
            
            xhr.open("GET", "teacher_schedule_ajax.php?teacher_id=" + teacherId, true);
            xhr.send();
        });

        document.getElementById('showAuditoriumSchedule').addEventListener('click', function() {
            const auditorium = document.getElementById('auditoriumSelect').value;
            const xhr = new XMLHttpRequest();
            
            logRequest('auditorium', auditorium);
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById('result').innerHTML = xhr.responseText;
                }
            };
            
            xhr.open("GET", "auditorium_schedule_ajax.php?auditorium=" + auditorium, true);
            xhr.send();
        });

        window.addEventListener('load', getUserLocation);
    </script>
</body>
</html>