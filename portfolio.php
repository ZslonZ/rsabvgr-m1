<?php
//=========================================================================
// portfolio.php - публичная страница портфолио пользователя
// Открывается по ссылке : web.218.ymk89.ru/portfolio.php
//=========================================================================

require "BD.php";

// Получаем id пользователя из адресной строки
// Например: web.218.ymk89.ru/portfolio.php?id=2 == $_GET['id'] == 2
// (int) - приводим к числу чтобы защититься от взлома
$userID = (int)($_GET['id']);
var_dump($user_id);

if ($userID === 0) {
    header("Location: index.php");
    exit();

}

    // ===========================================================
    // ЗАГРУЖАЕМ ДАННЫЕ ИЗ ТАБЛИЦЫ portfolio
    // ===========================================================

    // Личные данные
    $stmtLD = $pdo->prepare("SELECT * FROM portfolio WHERE user_id = :zon_uid"); // prepare() - подготавливает запрос к выполнению
    $stmtLD->execute([':zon_uid' => $userID]);// Подставляем реальные знчаение вместо параметров
    $portfolio = $stmtLD->fetch(PDO::FETCH_ASSOC);// fetch() - достает одну строку из результата поиска
    if(!$portfolio) $portfolio = []; // если нет записи (первый раз пользователь заходит в ЛК) - пустой массив, чтобы не было ошибок


    echo '<pre>' . print_r($portfolio, 1) . '</pre>';

















?>


















<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Портфолио</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Шрифты -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair:ital,opsz,wght@0,5..1200,300..900;1,5..1200,300..900&display=swap" rel="stylesheet">
    <!-- Шрифты -->
</head>
<body>
    
    <section class="hero">
        <!-- Аватар -->
        <div class="avatar">Е</div>
        <!-- Имя пользователя -->
        <h1><span>Егор</span></h1>
        <!-- Профессия -->
        <div class="profession">Информационные системы и программирования</div>
        <!-- Город -->
        <div class="location">Салехард</div>
    </section>

    <div class="container">
        <!-- Левая колонка -->
        <div class="main-content">

            <!-- КАРТОЧКА: О СЕБЕ -->
            <div class="card">
                <div class="section-label">О себе</div>
                <p class="about-text">Это текст о себе. Я люблю ходить на пары!</p>
                <p class="empty">Раздел "О себе не заполнен."</p>
            </div>

            <!-- КАРТОЧКА: Навыки -->
            <div class="card">
                <div class="section-label">Навыки</div>
                <!--сам навык-->
                <div class="skill-item">
                    <div class="skill-header">
                        <span>PHP</span>
                        <span>40%</span>
                    </div>
                    <div class="skill-bar-bg">
                        <div class="skill-bar-fill" style="width: 25%"></div>
                    </div>
                </div>
            </div>


        </div>
        <!-- Правая колонка -->
        <div class="sidebar">
            <div class="card">
                <div class="section-label">Контакты</div>
                <!-- Телефон -->
                <div class="contact-item">
                    <div class="contact-icon">📞</div>
                    <div>
                        <div class="contact-label">Телефон</div>
                        <div class="contact-value">
                            <a href="">8(111)-111-11-11</a>
                        </div>
                    </div>
                </div>
                <!-- Телеграмм -->
                <div class="contact-item">
                    <div class="contact-icon">✈️</div>
                    <div>
                        <div class="contact-label">Telegram</div>
                        <div class="contact-value">
                            <a href="">@ewfwegerggdrftg</a>
                        </div>
                    </div>
                </div>
                <!-- Ссылка GitHub -->
                <div class="contact-item">
                    <div class="contact-icon">🐙</div>
                    <div>
                        <div class="contact-label">GitHub</div>
                        <div class="contact-value">
                            <a href="">https://github.com/foursix</a>
                        </div>
                    </div>
                </div>
                <!-- Email -->
                <div class="contact-item">
                    <div class="contact-icon">📧</div>
                    <div>
                        <div class="contact-label">Email</div>
                        <div class="contact-value">
                            <a href="">test-isip@mail.ru</a>
                        </div>
                    </div>
                </div>
            </div>
            
    <button id="sb" class="share-btn" onclick="copylink()">
        🔗 Скопировать ссылку
    </button>


    <div class="sidebar">
    <div class="card">
        <div class="section-label">Проект</div>
        <!--Телефон-->
        <div class="contact-item">
                    <div class="contact-icon">📞</div>
                    <div>
                        <div class="contact-label">Телефон</div>
                        <div class="contact-value">
                            <a href="">Не известно</a>
                        </div>
                    </div>
                </div>  
    </div>

    <div class="footer">
        Портфолио создано с помощью Porfolio System. При поддержки группы 23ИСиП
    </div>
</body>
</html>