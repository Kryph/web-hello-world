<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Contoso Light</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,.1);
        }
        h1 {
            color: #0078D4;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        .success {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Contoso Light</h1>

    <p class="success">
        Azure App Service erfolgreich bereitgestellt.
    </p>

    <h2>Systeminformationen</h2>

    <table>
        <tr>
            <td>Hostname</td>
            <td><?php echo gethostname(); ?></td>
        </tr>
        <tr>
            <td>PHP Version</td>
            <td><?php echo phpversion(); ?></td>
        </tr>
        <tr>
            <td>Server Zeit</td>
            <td><?php echo date("Y-m-d H:i:s"); ?></td>
        </tr>
        <tr>
            <td>Azure Website Name</td>
            <td><?php echo $_SERVER['WEBSITE_SITE_NAME'] ?? 'Lokale Ausführung'; ?></td>
        </tr>
        <tr>
            <td>Azure Region</td>
            <td><?php echo $_SERVER['REGION_NAME'] ?? 'Nicht verfügbar'; ?></td>
        </tr>
    </table>

</div>

</body>
</html>