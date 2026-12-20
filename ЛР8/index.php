<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Лабораторная работа №8</title>
<style>
* {
margin: 0;
padding: 0;
box-sizing: border-box;
font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
body {
background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #00c6fb 100%);
padding: 20px;
min-height: 100vh;
}
.container {
max-width: 1200px;
margin: 0 auto;
}
.header {
text-align: center;
margin-bottom: 30px;
padding: 30px;
background: rgba(255, 255, 255, 0.95);
border-radius: 15px;
box-shadow: 0 8px 25px rgba(30, 60, 114, 0.3);
border: 2px solid #2a5298;
}
.header h1 {
color: #1e3c72;
font-size: 2.5em;
margin-bottom: 10px;
text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
}
.header p {
color: #2a5298;
font-size: 1.2em;
}
.navigation {
display: flex;
gap: 15px;
margin-bottom: 30px;
flex-wrap: wrap;
justify-content: center;
}
.nav-btn {
padding: 15px 30px;
background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
color: white;
border: none;
border-radius: 25px;
cursor: pointer;
font-size: 16px;
font-weight: bold;
transition: all 0.3s ease;
box-shadow: 0 4px 15px rgba(30, 60, 114, 0.4);
}
.nav-btn:hover {
transform: translateY(-3px);
box-shadow: 0 6px 20px rgba(30, 60, 114, 0.6);
background: linear-gradient(135deg, #00c6fb 0%, #0072ff 100%);
}
.content {
background: rgba(255, 255, 255, 0.98);
padding: 40px;
border-radius: 20px;
box-shadow: 0 8px 25px rgba(30, 60, 114, 0.3);
min-height: 500px;
border: 2px solid #2a5298;
}
.task {
display: none;
}
.task.active {
display: block;
animation: fadeIn 0.5s ease;
}
@keyframes fadeIn {
from { opacity: 0; transform: translateY(10px); }
to { opacity: 1; transform: translateY(0); }
}
.task h2 {
color: #1e3c72;
margin-bottom: 25px;
font-size: 2em;
text-align: center;
border-bottom: 3px solid #00c6fb;
padding-bottom: 15px;
}
.multiplication-table {
display: grid;
grid-template-columns: repeat(11, 1fr);
gap: 2px;
margin-top: 20px;
background: #2a5298;
padding: 2px;
border-radius: 10px;
overflow: hidden;
}
.cell {
padding: 12px;
text-align: center;
border: 1px solid #1e3c72;
background: white;
font-weight: bold;
transition: all 0.2s ease;
}
.cell:hover {
background: #e6f7ff;
transform: scale(1.05);
z-index: 1;
}
.cell.header {
background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
color: white;
}
.calendar {
max-width: 700px;
margin: 20px auto;
background: white;
border-radius: 15px;
overflow: hidden;
box-shadow: 0 6px 20px rgba(30, 60, 114, 0.3);
border: 2px solid #2a5298;
}
.calendar-header {
text-align: center;
margin-bottom: 20px;
font-size: 28px;
font-weight: bold;
padding: 20px;
background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
color: white;
}
.calendar-grid {
display: grid;
grid-template-columns: repeat(7, 1fr);
gap: 1px;
background: #2a5298;
}
.calendar-day {
padding: 15px;
text-align: center;
background: white;
border: 1px solid #2a5298;
font-weight: bold;
transition: all 0.2s ease;
}
.calendar-day:hover {
background: #f0f8ff;
transform: scale(1.05);
}
.calendar-day.weekend {
background: #e6f7ff;
color: #0072ff;
}
.calendar-day.holiday {
background: #ffebee;
color: #d32f2f;
font-weight: bold;
}
.calendar-day.header {
background: linear-gradient(135deg, #00c6fb 0%, #0072ff 100%);
color: white;
font-size: 16px;
}
.calendar-day.other-month {
background: #f5f5f5;
color: #bdbdbd;
}
.calendar-controls {
display: flex;
justify-content: center;
gap: 20px;
margin-bottom: 30px;
padding: 20px;
background: rgba(42, 82, 152, 0.1);
border-radius: 15px;
}
.calendar-controls select {
padding: 12px 20px;
border: 2px solid #2a5298;
border-radius: 25px;
background: white;
color: #1e3c72;
font-size: 16px;
font-weight: bold;
outline: none;
cursor: pointer;
transition: all 0.3s ease;
}
.calendar-controls select:hover {
border-color: #00c6fb;
box-shadow: 0 0 10px rgba(0, 198, 251, 0.5);
}
.form-group {
margin-bottom: 25px;
}
.form-group label {
display: block;
margin-bottom: 8px;
font-weight: bold;
color: #1e3c72;
font-size: 1.1em;
}
.form-group input {
width: 100%;
padding: 15px;
border: 2px solid #2a5298;
border-radius: 15px;
font-size: 16px;
background: #f8fdff;
outline: none;
transition: all 0.3s ease;
}
.form-group input:focus {
border-color: #00c6fb;
box-shadow: 0 0 10px rgba(0, 198, 251, 0.5);
background: white;
}
.submit-btn {
background: linear-gradient(135deg, #00c6fb 0%, #0072ff 100%);
color: white;
padding: 18px 40px;
border: none;
border-radius: 25px;
cursor: pointer;
font-size: 18px;
font-weight: bold;
display: block;
margin: 30px auto 0;
width: 250px;
transition: all 0.3s ease;
box-shadow: 0 4px 15px rgba(0, 114, 255, 0.4);
}
.submit-btn:hover {
transform: translateY(-3px);
box-shadow: 0 6px 20px rgba(0, 114, 255, 0.6);
background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
}
.result-message {
margin-top: 20px;
padding: 15px;
border-radius: 10px;
text-align: center;
font-weight: bold;
background: #e8f5e9;
color: #2e7d32;
border: 2px solid #4caf50;
}
</style>
</head>
<body>
<div class="container">
<div class="header">
<h1>Лабораторная работа № 8</h1>
<p>PHP задания: таблица умножения, календарь и регистрация</p>
</div>
<div class="navigation">
<button class="nav-btn" onclick="showTask(1)">Таблица умножения</button>
<button class="nav-btn" onclick="showTask(2)">Календарь</button>
<button class="nav-btn" onclick="showTask(3)">Регистрация</button>
</div>
<div class="content">
<div id="task1" class="task active">
<h2>Таблица умножения чисел от 0 до 10</h2>
<div class="multiplication-table">
<?php
// Задание 1: Таблица умножения на PHP
echo '<div class="cell header">×</div>';
for ($j = 1; $j <= 10; $j++) {
    echo '<div class="cell header">' . $j . '</div>';
}

for ($i = 1; $i <= 10; $i++) {
    echo '<div class="cell header">' . $i . '</div>';
    for ($j = 1; $j <= 10; $j++) {
        echo '<div class="cell">' . ($i * $j) . '</div>';
    }
}
?>
</div>
</div>

<div id="task2" class="task">
<h2>Календарь на месяц</h2>
<div class="calendar-controls">
<form method="GET" action="" style="display: flex; gap: 20px; align-items: center;">
<select name="month" id="monthSelect" onchange="this.form.submit()">
<?php
$months = ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 
           'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'];
$currentMonth = isset($_GET['month']) ? (int)$_GET['month'] : date('n') - 1;
$currentYear = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

for ($i = 0; $i < 12; $i++) {
    $selected = ($i == $currentMonth) ? 'selected' : '';
    echo "<option value='$i' $selected>{$months[$i]}</option>";
}
?>
</select>
<select name="year" id="yearSelect" onchange="this.form.submit()">
<?php
for ($year = 1999; $year <= 2040; $year++) {
    $selected = ($year == $currentYear) ? 'selected' : '';
    echo "<option value='$year' $selected>$year</option>";
}
?>
</select>
</form>
</div>
<div class="calendar">
<?php
// для вывода календаря
function printCalendar($month = null, $year = null) {
    if ($month === null) $month = date('n') - 1;
    if ($year === null) $year = date('Y');
    
    $months = ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 
               'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'];
    
    // Праздничные дни (месяц, день)
    $holidays = [
        [1, 1], [1, 2], [1, 3], [1, 4], [1, 5], [1, 6], [1, 7], [1, 8],
        [2, 23],
        [3, 8],
        [5, 1], [5, 9],
        [6, 12],
        [11, 4]
    ];
    
    $firstDay = mktime(0, 0, 0, $month + 1, 1, $year);
    $daysInMonth = date('t', $firstDay);
    $dayOfWeek = date('N', $firstDay);
    
    echo "<div class='calendar-header'>{$months[$month]} {$year}</div>";
    echo "<div class='calendar-grid'>";
    
   
    $daysOfWeek = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
    foreach ($daysOfWeek as $day) {
        echo "<div class='calendar-day header'>$day</div>";
    }
    
   
    for ($i = 1; $i < $dayOfWeek; $i++) {
        echo "<div class='calendar-day other-month'></div>";
    }
    
 
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $currentDate = mktime(0, 0, 0, $month + 1, $day, $year);
        $dayOfWeek = date('N', $currentDate);
        
        $classes = ['calendar-day'];
        
      
        if ($dayOfWeek >= 6) {
            $classes[] = 'weekend';
        }
        
       
        foreach ($holidays as $holiday) {
            if ($holiday[0] == ($month + 1) && $holiday[1] == $day) {
                $classes[] = 'holiday';
                break;
            }
        }
        
        echo "<div class='" . implode(' ', $classes) . "'>$day</div>";
    }
    
    echo "</div>";
}


printCalendar($currentMonth, $currentYear);
?>
</div>
</div>

<div id="task3" class="task">
<h2>Форма регистрации пользователя</h2>
<form action="register.php" method="POST" id="registrationForm">
<div class="form-group">
<label for="fullname">ФИО:</label>
<input type="text" id="fullname" name="fullname" required placeholder="Введите ваше полное имя">
</div>
<div class="form-group">
<label for="login">Логин:</label>
<input type="text" id="login" name="login" required placeholder="Придумайте логин">
</div>
<div class="form-group">
<label for="password">Пароль:</label>
<input type="password" id="password" name="password" required placeholder="Введите пароль">
</div>
<div class="form-group">
<label for="birthdate">Дата рождения:</label>
<input type="date" id="birthdate" name="birthdate" required>
</div>
<button type="submit" class="submit-btn">Зарегистрироваться</button>
</form>
</div>
</div>
</div>

<script>
function showTask(taskNumber) {
document.querySelectorAll('.task').forEach(task => {
task.classList.remove('active');
});
document.getElementById('task' + taskNumber).classList.add('active');
}


document.addEventListener('DOMContentLoaded', function() {
showTask(1);
});
</script>
</body>
</html>