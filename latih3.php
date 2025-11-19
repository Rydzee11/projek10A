<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
    Kapal Asing, Silahkan Identifikasi Diri Anda! <br>
    <?php
    // Berikut ini adlaah inisiasi beberapa variabel
    $namad = "Bejo";
    $namat = "Noto";
    $namab = "Negoro";
    ?>
    <b>Ini adalah kapal Federasi Planet USS Enterprise.<br>
    <?php
        print("Saya $namad,$namat,$namab, Kapten Kapal.</b>");
        print $namad.$namat.$namab;
        echo "<br>";
        echo "saya", $namad,$namat,$namab;

        print "<br><br>";
        print "<b>A12.2024.07218 - Muhamad Farid Alfarizi</b>";
    ?>      
</body>
</html>
<!-- hasil analisa: penyebab terjadinya eror saat dibuka di browser karena pada baris ke16 pemisah variabelnya menggunakan tanda koma(,) padahal seharusnya menggunakan tanda titik(.).
 tapi kalau menggunakan tanda pemisah yang lain juga akan eror, seperti menggunakan tanda petik satu(') dan tanda strip(-) --> 