<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Страница с боковым меню</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            display: flex;
            min-height: 100vh;
            background-color: #f5f5f5;
        }

        /* Боковое меню */
        .sidebar {
            width: 80px;
            height: 100vh;
            background: #2c3e50;
            position: fixed;
            left: 0;
            top: 0;
            transition: all 1s ease;
            z-index: 1000;
            overflow: hidden;
        }

        .sidebar:hover {
            width: 250px;
        }

        /* Пункты меню */
        .menu-item {
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            display: block;
            white-space: nowrap;
            transition: background-color 0.3s ease;
            border-bottom: 1px solid #34495e;
        }

        .menu-item:hover {
            background-color: #34495e;
        }

        .menu-item i {
            margin-right: 40px;
            width: 20px;
            text-align: center;
        }

        .menu-item .men {
            margin-right: 1px;
            text-align: center;

        }

        /* Основное содержимое */
        .content {
            flex: 1;
            margin-left: 60px;
            padding: 40px;
            background: white;
            min-height: 100vh;
        }

        .content h1 {
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 2.5em;
        }

        .content h2 {
            color: #34495e;
            margin: 40px 0 20px 0;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }

        .content p {
            line-height: 1.8;
            margin-bottom: 20px;
            color: #555;
            text-align: justify;
        }

        .navigation {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 10px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background: #2980b9;
        }

        /* Адаптивность */
        @media (max-width: 768px) {
            .sidebar:hover {
                width: 200px;
            }

            .content {
                margin-left: 60px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Боковое меню -->
    <nav class="sidebar">
        <a href="#" class="menu-item">
            <i class="men"></i>MENU
        </a>
        <a href="#" class="menu-item">
            <i>✏️</i>EDIT
        </a>
        <a href="#" class="menu-item">
            <i>❤️</i>FAVORITES
        </a>
        <a href="#" class="menu-item">
            <i>🕑</i>HISTORY
        </a>
        <a href="#" class="menu-item">
            <i>🛡️</i>SECURITY
        </a>
        <a href="#" class="menu-item">
            <i>⚙️</i>SETTINGS
        </a>

    </nav>

    <!-- Основное содержимое -->
    <main class="content">
        <h1>WHAT IS LOREM IPSUM?</h1>

        <p>LOREM IPSUM IS SIMPLY DUMMY TEXT OF THE PRINTING AND TYPESETTING INDUSTRY. LOREM IPSUM HAS BEEN THE
            INDUSTRY'S STANDARD DUMMY TEXT EVER SINCE THE 1500S, WHEN AN UNKNOWN PRINTER TOOK A GALLEY OF TYPE AND
            SCRAMBLED IT TO MAKE A TYPE SPECIMEN BOOK. IT HAS SURVIVED NOT ONLY FIVE CENTURIES, BUT ALSO THE LEAP INTO
            ELECTRONIC TYPESETTING, REMAINING ESSENTIALLY UNCHANGED.</p>

        <p>IT WAS POPULARISED IN THE 1960S WITH THE RELEASE OF LETRASET SHEETS CONTAINING LOREM IPSUM PASSAGES, AND MORE
            RECENTLY WITH DESKTOP PUBLISHING SOFTWARE LIKE ALDUS PAGEMAKER INCLUDING VERSIONS OF LOREM IPSUM.</p>

        <h2>WHY DO WE USE IT?</h2>

        <p>IT IS A LONG ESTABLISHED FACT THAT A READER WILL BE DISTRACTED BY THE READABLE CONTENT OF A PAGE WHEN LOOKING
            AT ITS LAYOUT. THE POINT OF USING LOREM IPSUM IS THAT IT HAS A MORE-OR-LESS NORMAL DISTRIBUTION OF LETTERS,
            AS OPPOSED TO USING 'CONTENT HERE, CONTENT HERE', MAKING IT LOOK LIKE READABLE ENGLISH.</p>

        <p>MANY DESKTOP PUBLISHING PACKAGES AND WEB PAGE EDITORS NOW USE LOREM IPSUM AS THEIR DEFAULT MODEL TEXT, AND A
            SEARCH FOR 'LOREM IPSUM' WILL UNCOVER MANY WEB SITES STILL IN THEIR INFANCY. VARIOUS VERSIONS HAVE EVOLVED
            OVER THE YEARS, SOMETIMES BY ACCIDENT, SOMETIMES ON PURPOSE (INJECTED HUMOUR AND THE LIKE).</p>

        <h2>WHERE DOES IT COME FROM?</h2>

        <p>CONTRARY TO POPULAR BELIEF, LOREM IPSUM IS NOT SIMPLY RANDOM TEXT. IT HAS ROOTS IN A PIECE OF CLASSICAL LATIN
            LITERATURE FROM 45 BC, MAKING IT OVER 2000 YEARS OLD. RICHARD MCCLINTOCK, A LATIN PROFESSOR AT
            HAMPDEN-SYDNEY COLLEGE IN VIRGINIA, LOOKED UP ONE OF THE MORE OBSCURE LATIN WORDS, CONSECTETUR, FROM A LOREM
            IPSUM PASSAGE, AND GOING THROUGH THE CITIES OF THE WORD IN CLASSICAL LITERATURE, DISCOVERED THE UNDOUBTABLE
            SOURCE.</p>

        <p>LOREM IPSUM COMES FROM SECTIONS 1.10.32 AND 1.10.33 OF "DE FINIBUS BONORUM ET MALORUM" (THE EXTREMES OF GOOD
            AND EVIL) BY CICERO, WRITTEN IN 45 BC. THIS BOOK IS A TREATISE ON THE THEORY OF ETHICS, VERY POPULAR DURING
            THE RENAISSANCE. THE FIRST LINE OF LOREM IPSUM, "LOREM IPSUM DOLOR SIT AMET.", COMES FROM A LINE IN SECTION
            1.10.32.</p>

        <h2>WHERE CAN I GET SOME?</h2>

        <p>THERE ARE MANY VARIATIONS OF PASSAGES OF LOREM IPSUM AVAILABLE, BUT THE MAJORITY HAVE SUFFERED ALTERATION IN
            SOME FORM, BY INJECTED HUMOUR, OR RANDOMISED WORDS WHICH DON'T LOOK EVEN SLIGHTLY BELIEVABLE. IF YOU ARE
            GOING TO USE A PASSAGE OF LOREM IPSUM, YOU NEED TO BE SURE THERE ISN'T ANYTHING EMBARRASSING HIDDEN IN THE
            MIDDLE OF TEXT.</p>

        <p>ALL THE LOREM IPSUM GENERATORS ON THE INTERNET TEND TO REPEAT PREDEFINED CHUNKS AS NECESSARY, MAKING THIS THE
            FIRST TRUE GENERATOR ON THE INTERNET. IT USES A DICTIONARY OF OVER 200 LATIN WORDS, COMBINED WITH A HANDFUL
            OF MODEL SENTENCE STRUCTURES, TO GENERATE LOREM IPSUM WHICH LOOKS REASONABLE.</p>



        <div class="navigation">
            <a href="/" class="btn">На главную</a>
            <a href="/table" class="btn">К таблице</a>
            <a href="/menu" class="btn">Обновить</a>
        </div>
    </main>
</body>

</html>