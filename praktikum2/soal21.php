<?php
function cetak($arr) {

    for ($x - 0; $x < count($arr); $x++) {
        echo "Nama: $arr[$x]\n";
    }
}

$nama = array("Andi", "Budi", "Cecep");
cetak($nama);

echo "setelah menghapus elemen pertama menggunakan array_splice \n";
array_splice($nama, 0, 2); // Menghapus "Andi"
cetak($nama);
?>