<?php
require_once 'koneksi.php';

$v_server= mysqli_get_server_info($koneksi);
mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>tes koneksi database</h1>
    <p>

    </p>
    <table>
        <tr>
            <td>host</td>
            <td>host<?php echo htmlspecialchars($host); ?></td>
        </tr>
        <tr>
            <td>Data Base</td>
            <td>host<?php echo htmlspecialchars($database); ?></td>
        </tr>
        <tr>
            <td>Server</td>
            <td>host<?php echo htmlspecialchars($v_server); ?></td>
        </tr>
    </table>
</body>

</html>