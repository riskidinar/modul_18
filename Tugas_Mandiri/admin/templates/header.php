<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    <style>

        body {
            margin: 0;
            font-family: Arial;
            display: flex;
            background: #f4f6f9;
        }

        /* SIDEBAR */

        .sidebar {
            width: 220px;
            background: #2c3e50;
            color: white;
            min-height: 100vh;
        }

        .sidebar h2 {
            text-align: center;
            padding: 15px;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            color: white;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #34495e;
        }

        .active {
            background: #1abc9c;
        }

        /* MAIN */

        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* CONTENT */

        .content {
            flex: 1;
            padding: 20px;
        }

        /* FOOTER */

        .footer {
            background: #eee;
            padding: 12px;
            text-align: center;
        }

    </style>

</head>

<body>