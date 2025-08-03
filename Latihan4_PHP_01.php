<?php
    # 1)if
    echo "1)If<br>";
    $angka = 10;

    if($angka > 5){
        echo "Angka lebih besar dari 5";
    }

    # 2)if-else
    echo "<br><br>2)If else<br>";
    $umur = 14;

    if($umur > 17){
        echo "Umur lebih dari 17 tahun";
    }else{
        echo "Umur kurang dari 17 tahun";
    }

    # 3)else if
    echo "<br><br>3)Else if<br>";
    $nilai = 75;

    if ($nilai >= 90) {
        echo "Nilai Anda adalah A.";
    } elseif ($nilai >= 80) {
        echo "Nilai Anda adalah B.";
    } elseif ($nilai >= 70) {
        echo "Nilai Anda adalah C.";
    } elseif ($nilai >= 60) {
        echo "Nilai Anda adalah D.";
    } else {
        echo "Nilai Anda adalah E.";
    }

    # 4)Switch
    echo "<br><br>4)switch <br>";
    $brand = "Toyota";
    switch($brand){
        case "Honda":
            echo "Honda<br>";
        break;
        case "Suzuki":
            echo "Suzuki<br>";
        break;
        case "Toyota":
            echo "Toyota<br>";
        break;
        default:
        echo "Not Recognized<br>";            
    }

    # 5)For
    echo "<br><br>5)For <br>";
    for($a = 1; $a <=10; $a++){
        echo $a;
        echo"<br>";
    }

    # 6)While
    echo "<br><br>6)While <br>";
    $ulang = 1;
    while($ulang <= 8){
        echo"Perulangan ke-$ulang<br>";
        $ulang++;
    }

    # 7)Do-While
    echo "<br><br>7)While <br>";
    $iterasi = 1;

    do {
        echo "Iterasi ke-$iterasi<br>";
        $iterasi++;
    } while ($iterasi <= 5);

    # 8)For Each
    echo "<br><br>8)For Each <br>";
    $buah = array("Apel", "Belimbing", "Ceri", "Durian");
    foreach($buah as $value){
        echo "$value<br>";
    }
?>