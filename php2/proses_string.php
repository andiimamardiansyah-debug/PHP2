<?php
if (isset($_POST['teks'])) {
    $teks = $_POST['teks'];
    $jumlah = strlen($teks);

    echo "<h3>Hasil Perhitungan</h3>";
    echo "Teks: $teks<br>";
    echo "Jumlah karakter: $jumlah";
}
?>
