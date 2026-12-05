<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Лабораторные работы по PHP</title>
	<style>
		body { font-family: system-ui, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; line-height: 1.6; }
		h1 { border-bottom: 2px solid #777bb4; padding-bottom: 10px; }
		h2 { color: #4f52a3; margin-top: 30px; }
		ul { list-style-type: none; padding: 0; }
		li { margin: 8px 0; padding: 8px 12px; background: #f4f4f9; border-radius: 6px; }
		a { text-decoration: none; color: #333; font-weight: 500; }
		a:hover { color: #777bb4; }
		code { background: #eef; padding: 2px 6px; border-radius: 4px; font-size: 0.9em; }
	</style>
 </head>
<body>
	<h1>Лабораторные работы по PHP</h1>
	
	<h2>Лабораторная работа №1. Знакомство с PHP</h2>
	<ul>
		<li><a href="lab1/phpinfo.php">phpinfo.php</a> — информация о сервере</li>
 		<li><a href="lab1/vars.php">vars.php</a> — переменные и типы</li>
		<li><a href="lab1/if.php">if.php</a> — конструкция if-elseif-else</li>
		<li><a href="lab1/switch.php">switch.php</a> — конструкция switch</li>
		<li><a href="lab1/match.php">match.php</a> — конструкция match (PHP 8+)</li>
		<li><a href="lab1/array.php">array.php</a> — работа с массивами</li>
		<li><a href="lab1/constant.php">constant.php</a> — константы</li>
	</ul>

	<h2>Лабораторная работа №2. Циклы и пользовательские функции</h2>
	<ul>
		<li><a href="lab2/for.php">for.php</a> — цикл for</li>
		<li><a href="lab2/while.php">while.php</a> — цикл while</li>
		<li><a href="lab2/table.php">table.php</a> — практическое использование циклов</li>
		<li><a href="lab2/menu.php">menu.php</a> — цикл foreach</li>
		<li><a href="lab2/funcs.php">funcs.php</a> — анонимные функции и map</li>
		<li><a href="lab2/gettable.php">gettable.php</a> — функция с параметрами по умолчанию</li>
		<li><a href="lab2/getmenu.php">getmenu.php</a> — функция отрисовки меню</li>
	</ul>
	<h2>Лабораторная работа №3. Встроенные функции</h2>
	<ul>
		<li><a href="lab3/strings.php">strings.php</a> — функции обработки строк</li>
		<li><a href="lab3/date.php">date.php</a> — функции даты и времени</li>
		<li><a href="lab3/constants.php">constants.php</a> — все константы PHP</li>
		<li><a href="lab3/functions.php">functions.php</a> — функции по модулям</li>
		<li><a href="lab3/site/index.php">site/index.php</a> — макет сайта</li>
	</ul>
	<h2>Лабораторная работа №4. Обработка форм</h2>
	<ul>
		<li><a href="lab3/site/index.php">site/index.php</a> — макет сайта с GET-параметрами</li>
		<li><a href="lab3/site/index.php?id=about">site/?id=about</a> — страница «О нас»</li>
		<li><a href="lab3/site/index.php?id=contact">site/?id=contact</a> — страница «Контакты»</li>
		<li><a href="lab3/site/index.php?id=table">site/?id=table</a> — таблица с POST-формой</li>
		<li><a href="lab3/site/index.php?id=calc">site/?id=calc</a> — калькулятор внутри сайта</li>
		<li><a href="lab3/calculator.php">calculator.php</a> — отдельный калькулятор</li>
	</ul>
	<h2>Лабораторная работа №5. Работа с файлами. Загрузка файлов на сервер</h2>
	<ul>
		<li><a href="lab5/file.php">file.php</a> — гостевая книга (запись в файл)</li>
		<li><a href="lab5/upload.php">upload.php</a> — загрузка файлов на сервер</li>
		<li><a href="lab5/upload/index.php">upload/index.php</a> — галерея изображений</li>
		<li><a href="lab3/site/index.php?id=contact">site/?id=contact</a> — форма обратной связи (email)</li>
	</ul>
	<h2>Лабораторная работа №6. Cookie и сессии</h2>
	<ul>
		<li><a href="lab6/cookie.php">cookie.php</a> — счётчик посещений через куки</li>
		<li><a href="lab6/page1.php">page1.php</a> — сессии, страница 1</li>
		<li><a href="lab6/page2.php">page2.php</a> — сессии, страница 2</li>
		<li><a href="lab6/page3.php">page3.php</a> — сессии, страница 3</li>
	</ul>
	<h2>Лабораторная работа №7. ООП</h2>
	<ul>
		<li><a href="lab7/users.php">users.php</a> — классы User и SuperUser</li>
		<li><a href="https://plantuml.apps.uni-hamburg.de/png/hP2nRi8m48PtFyMDH2HIPzG5CJ6ZRfMGcnp1Ql1PjWDIMoJQlW8FmW0JuXsSL-19QeT62OXk7Uzy__T_idaLKd7D5v0Mt9YXjLgyb1R7ASc9U4DuOAn-WIU36juPG5_o1Gx0-4kPXxcWNCZE8b7-VaKwwnvDfvxenpArlIuWXgju3BVXAAJDd5PZEQDUD80bYUn2pF0N6B5repaf5UhMLLE1_w8HGnTrNyfBrCsF7qdIYZ0coI9eaSyjqAp-I1yFxKRn566erFCeoAFn-wOOpfijA2sMt293cK6WtBBQah-1xkHsrQSxkeFRLz_kK7rT51hc3m00">classes.puml</a> — диаграмма классов</li>
	</ul>
	<h2>Лабораторная работа №8. Гостевая книга на MySQL</h2>
	<ul>
		<li><a href="lab8/gbook.php">gbook.php</a> — гостевая книга (MySQL)</li>
	</ul>
</body>
</html>
