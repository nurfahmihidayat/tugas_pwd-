<!DOCTYPE html>
<html lang="en">
<!-- NUR FAHMI 25012055 TI-2B -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ini untuk </title>
    <style>
    body {
        font-family: Arial, Helvetica, sans-serif;
        margin: 40px;
    }

    h1 {
        color: darkblue;
    }

    label {
        display: block;
        margin-top: 12px;
        font-weight: bold;
    }

    label.pilihan {
        display: inline;
        font-weight: normal;
        margin-top: 16px;
    }

    input[type="text"],
    select,
    textarea {
        width: 320px;
        padding: 6px;
    }

    button {
        padding: 6px 16px;
        color: white;
        background-color: #1f3864;
    }
    </style>
</head>

<body>
    <header>
        <h1>
            Formulir Pendaftaran
        </h1>
    </header>
    <main>
        <form method="POST" action="proses.php">
            <label for="nama">Nama</label>
            <input type="text" name="nama"><br>
            <label for="nim">Nim</label>
            <input type="number" name="nim"><br>
            <div>
                <label for="studi">Program Studi</label>
                <select id="ps" name="ps">
                    <option value="basdat">basdat</option>
                    <option value="jawa">jawa</option>
                    <option value="pbo">pbo</option>
                </select>
            </div>

            <label for="kelamin">kelamin</label>
            <label class="pilihan">
                <input type="radio" name="klm" value="laki laki">laki laki
                <input type="radio" name="klm" value="Perampuan">perempuan
            </label>
            <label for="alamat">Alamat</label>
            <textarea name="alamat" placeholder="alamat"></textarea>
            <button type="submit" name="submit" value="kirim">Kirim</button>
        </form>
    </main>
</body>

</html>