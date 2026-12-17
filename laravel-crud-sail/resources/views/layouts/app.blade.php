
<!DOCTYPE html>
<html lang="eu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Produktuen Kudeaketa</title>
    <style>
        /* Moodle-ren antzeko estiloak */
        .moodle-style {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .moodle-container {
            background: white;
            border-radius: 5px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .moodle-header {
            background: #036;
            color: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 3px;
        }
        .moodle-button {
            display: inline-block;
            background: #036;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            margin-right: 5px;
        }
        .moodle-button:hover {
            background: #024;
        }
        .moodle-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .moodle-table th, .moodle-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .moodle-table th {
            background-color: #f2f2f2;
        }
        .moodle-form input, .moodle-form textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 3px;
            box-sizing: border-box;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 3px;
        }
        .alert-success {
            background-color: #dff0d8;
            color: #3c763d;
            border: 1px solid #d6e9c6;
        }
    </style>
</head>
<body>
<div class="moodle-style">
    <div class="moodle-container">
        @yield('content')
    </div>
</div>
</body>
</html>
