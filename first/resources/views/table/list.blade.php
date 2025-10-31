<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Фиксированная таблица</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f5f5f5;
            margin: 0;
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        .table-container {
            overflow: auto;
            max-height: 400px;
            border: 1px solid #ddd;
            background: white;
            margin: 20px 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            min-width: 800px;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        /* Фиксированный заголовок - используем first-child */
        thead tr:first-child th {
            position: sticky;
            top: 0;
            background-color: #4CAF50;
            color: white;
            z-index: 10;
        }

        /* Фиксированный первый столбец - используем first-child */
        tbody tr td:first-child {
            position: sticky;
            left: 0;
            background-color: #f1f1f1;
            font-weight: bold;
            z-index: 5;
        }

        /* Первый столбец в заголовке - используем first-child */
        thead tr:first-child th:first-child {
            position: sticky;
            left: 0;
            z-index: 15;
            background-color: #2E7D32;
        }

        /* Четные строки - используем nth-child(even) */
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Центрирование ячеек кроме первой - используем not(:first-child) */
        td:not(:first-child) {
            text-align: center;
        }

        /* Навигационные кнопки */
        .navigation {
            text-align: center;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 10px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #45a049;
        }
    </style>
</head>

<body>
    <h1>Таблица с фиксированными элементами</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    @foreach($headers as $header)
                        <th>{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($tableData as $row)
                    <tr>
                        @foreach($row as $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="navigation">
        <a href="/" class="btn">На главную</a>
        <a href="/table" class="btn">Обновить</a>
    </div>

</body>

</html>