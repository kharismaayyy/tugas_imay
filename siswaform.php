<?php
$jumlah = $_POST['jumlah'] ?? 0;
$nama_panggilan = $_POST['nama_panggilan'] ?? [];
$nama_lengkap   = $_POST['nama_lengkap'] ?? [];
$umur           = $_POST['umur'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Input Data Siswa</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #fafafa;
        color: #333;
        padding: 20px;
    }
    h1, h2, h3 {
        color: maroon;
    }
    form {
        background: #fff0f0;
        border: 2px solid maroon;
        padding: 20px;
        margin: 20px auto;
        max-width: 500px;
        border-radius: 8px;
    }
    input[type="text"], input[type="number"] {
        padding: 6px;
        margin: 5px 0 12px 0;
        width: 95%;
        border: 1px solid maroon;
        border-radius: 4px;
    }
    input[type="submit"], input[type="reset"], button {
        background: maroon;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        margin-top: 10px;
    }
    input[type="submit"]:hover, input[type="reset"]:hover, button:hover {
        background: #800000;
    }
    table {
        border-collapse: collapse;
        margin: 20px auto;
        width: 80%;
    }
    table, th, td {
        border: 1px solid maroon;
    }
    th {
        background: maroon;
        color: white;
        padding: 10px;
    }
    td {
        padding: 8px;
        text-align: center;
    }
</style>
</head>
<body>
    <h1>Form Input Data Siswa</h1>

    <form method="post">
        <h3>Masukkan jumlah siswa yang akan diinput:</h3>
        <input type="number" name="jumlah" placeholder="Jumlah siswa" required>
        <br>
        <input type="submit" value="Lanjut">
        <input type="reset" value="Reset">
    </form>

    <?php if ($jumlah > 0 && empty($nama_panggilan)): ?>
    <form method="post">
        <input type="hidden" name="jumlah" value="<?php echo htmlspecialchars($jumlah); ?>">
        <h3>Jumlah siswa: <?php echo htmlspecialchars($jumlah); ?></h3>
        <?php for ($i = 1; $i <= $jumlah; $i++): ?>
            <h4>Siswa <?php echo $i; ?></h4>
            <label>Nama Panggilan:</label>
            <input type="text" name="nama_panggilan[]" required><br>
            <label>Nama Lengkap:</label>
            <input type="text" name="nama_lengkap[]" required><br>
            <label>Umur:</label>
            <input type="number" name="umur[]" required><br>
        <?php endfor; ?>
        <input type="submit" value="Simpan Data">
    </form>
    <?php endif; ?>

    <?php if (!empty($nama_panggilan)): ?>
    <h2>Data Siswa</h2>
    <h3>Jumlah siswa yang diinput: <?php echo htmlspecialchars($jumlah); ?></h3>
    <table>
        <tr>
            <th>Nama Panggilan</th>
            <th>Nama Lengkap</th>
            <th>Umur</th>
        </tr>
        <?php foreach ($nama_panggilan as $i => $np): ?>
            <tr>
                <td><?php echo htmlspecialchars($np); ?></td>
                <td><?php echo htmlspecialchars($nama_lengkap[$i]); ?></td>
                <td><?php echo htmlspecialchars($umur[$i]); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <form method="post">
        <button type="submit">Input Baru</button>
    </form>
    <?php endif; ?>
</body>
</html>
