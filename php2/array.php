<!DOCTYPE html>
<html>
<head>
    <title>Array Checkbox</title>
</head>
<body>
    <h3>Pilih Hobby Kamu:</h3>
    <form method="POST" action="">
        <input type="checkbox" name="hobby[]" value="Membaca"> Membaca<br>
        <input type="checkbox" name="hobby[]" value="Olahraga"> Olahraga<br>
        <input type="checkbox" name="hobby[]" value="Fotografi"> Fotografi<br>
        <input type="checkbox" name="hobby[]" value="Travelling"> Travelling<br>
        <input type="checkbox" name="hobby[]" value="Programming"> Programming<br>
        <input type="checkbox" name="hobby[]" value="Otomotif"> Otomotif<br>
        <input type="checkbox" name="hobby[]" value="Memancing"> Memancing<br>
        <input type="checkbox" name="hobby[]" value="Bermusik"> Bermusik<br>
        <input type="checkbox" name="hobby[]" value="Menyanyi"> Menyanyi<br><br>
        <input type="submit" name="proses" value="Proses">
    </form>

<?php
if (isset($_POST['proses'])) {
    if (!empty($_POST['hobby'])) {
        $hobby = $_POST['hobby'];
        $jumlah = count($hobby);

        echo "<h3>Hobby yang kamu pilih:</h3>";
        for ($i = 0; $i < $jumlah; $i++) {
            echo "- " . $hobby[$i] . "<br>";
        }
    } else {
        echo "<p style='color:red;'>Kamu belum memilih hobby apapun!</p>";
    }
}
?>
</body>
</html>
