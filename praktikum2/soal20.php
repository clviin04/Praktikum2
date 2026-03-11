<?php
function cetak($arr) {

    for ($x - 0; $x < count($arr); $x++) {
        echo "Nama: $arr[$x]\n";
    }
}

$nama = array("Andi", "Budi", "Cecep");
cetak($nama);
echo "setelah di update \n";
$nama[2]  = "zain";
cetak($nama);

echo "setelah diadd lebih dari satu buah nilai \n";
aarray_push($nama, "mega", "caca");
cetak($nama);
?> 