<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Angsuran</title>
</head>
<body>

<h2>Kalkulator Kredit Mobil</h2>

<form method="POST">
    <label>Harga Mobil (OTR):</label><br>
    <input type="number" name="otr" required><br><br>

    <label>DP (%):</label><br>
    <input type="number" name="dp" required><br><br>

    <label>Tenor (bulan):</label><br>
    <input type="number" name="tenor" required><br><br>

    <button type="submit">Hitung</button>
</form>

<hr>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $otr = $_POST['otr'];
    $dp_persen = $_POST['dp'];
    $tenor = $_POST['tenor'];

    $dp = $otr * ($dp_persen / 100);

    $pokok = $otr - $dp;

    if ($tenor <= 12) {
        $bunga = 0.12;
    } elseif ($tenor <= 24) {
        $bunga = 0.14;
    } else {
        $bunga = 0.165;
    }

    $total_bunga = $pokok * $bunga;

    $angsuran = ($pokok + $total_bunga) / $tenor;

    echo "<h3>Hasil Perhitungan:</h3>";
    echo "DP: Rp " . number_format($dp, 0, ',', '.') . "<br>";
    echo "Pokok Utang: Rp " . number_format($pokok, 0, ',', '.') . "<br>";
    echo "Bunga: " . ($bunga * 100) . "%<br>";
    echo "Angsuran per bulan: Rp " . number_format($angsuran, 0, ',', '.') . "<br>";
}
?>

</body>
</html>