<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
</head>
<body>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial;
            display: flex;
        }

        /* sidebar */
        .sidebar {
            width: 220px;
            background: #2c3e50;
            color: white;
            min-height: 100vh;
        }

        .sidebar h2 {
            text-align: center;
            padding: 12px;
        }

        .sidebar a {
            display: block;
            padding:  12px;
            color: white;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #34499e;
        }

        .active {
            background: #1abc9c;
        }

        /* Main layout*/
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Content */
        .content {
            flex: 1;
            padding: 20px;
        }

        /* Footer */
        .footer {
            background: #eee;
            padding: 10px;
            text-align: center;
        }
    </style>
</body>
</html>