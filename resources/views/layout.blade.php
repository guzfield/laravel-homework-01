<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Учебные группы')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #253047;
            line-height: 1.6;
        }

        header {
            background: #394b70;
            color: white;
            padding: 20px;
        }

        header a {
            color: white;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        h1, h2 {
            margin-top: 0;
        }

        a {
            color: #5269a8;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .btn {
            display: inline-block;
            background: #5269a8;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn:hover {
            background: #394b70;
            text-decoration: none;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="date"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #d4d9e2;
            border-radius: 8px;
            font-size: 16px;
        }

        input[type="checkbox"] {
            margin-right: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #f4f6fb;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 14px;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .inactive {
            background: #fef3c7;
            color: #92400e;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px 25px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .muted {
            color: #64748b;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <header>
        <div class="container" style="margin: 0 auto;">
            <a href="{{ route('groups.index') }}">
                🎓 Учебные группы
            </a>
        </div>
    </header>

    <main class="container">

        @if ($errors->any())
            <div class="errors">
                <strong>Проверьте введённые данные:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

    <footer>
        Учебные группы · Домашнее задание по Laravel
    </footer>

</body>
</html>