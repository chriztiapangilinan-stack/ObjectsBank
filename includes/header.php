<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Dashboard</title>

    <link rel="icon" type="image/png" href="img/logo.png">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', Arial, sans-serif;
            background-color: #f0f4f8; 
            margin: 0;
            padding: 0;
        }

        a {
            text-decoration: none;
        }

        .credit {
            color: white;
        }

        .overdrawn {
            color: orange;
        }

        table {
            border-collapse: collapse;
            width: 70%;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
            background-color: rgba(255, 255, 255, 0.9);
            text-align: center;
            margin-top: 20px;
        }

        table th {
            background-color: rgba(1, 59, 139, 0.9);
            border: 2px solid black;
            padding: 10px;
        }

        table td {
            border: 1px solid black;
            padding: 8px;
        }

        table tr:nth-child(even) {
            background-color: rgba(116, 116, 116, 0.9);
        }

        table tr:nth-child(odd) {
            background-color: rgba(139, 139, 139, 0.9);
        }

        .logout-button {
            display: inline-block;
            padding: 10px 25px;
            background-color: #2563eb; 
            color: white; 
            font-weight: bold;
            border-radius: 6px;
            text-decoration: none;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            transition: background-color 0.3s ease;
        }

        .logout-button:hover {
            background-color: #1e40af;
        }


    </style>
</head>
<body>
