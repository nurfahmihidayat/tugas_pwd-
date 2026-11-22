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
    <style>
    .sukses {
        color: aliceblue;
        background-color: green;
        border-left: 6px solid #2e7d32;
        padding: 10px;
        margin-bottom: 16px #1e1e1e;
    }
    </style>

</head>


<body>
    <h1>tes koneksi database perpustakaan</h1>
    <p class="sukses">Koneksi ke MySQL berhasil.</p>

    <table>
        <tr>
            <td>Host</td>
            <td>: <?php echo htmlspecialchars($host); ?></td>
        </tr>
        <tr>
            <td>Data Base</td>
            <td>: <?php echo htmlspecialchars($database); ?></td>
        </tr>
        <tr>
            <td>Server</td>
            <td>: <?php echo htmlspecialchars($v_server); ?></td>
        </tr>
    </table>
</body>

</html>