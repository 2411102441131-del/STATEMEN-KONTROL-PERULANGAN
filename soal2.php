<?php
echo "<h2>Pasangan x + y + z = 25</h2>";

$jumlah_penyelesaian = 0;

echo "<h3>Semua Pasangan:</h3>";
for ($x = 1; $x <= 23; $x++) {
    for ($y = 1; $y <= 23; $y++) {
        for ($z = 1; $z <= 23; $z++) {
            if ($x + $y + $z == 25) {
                $jumlah_penyelesaian++;
                echo "x = $x, y = $y, z = $z<br>";
                
                // Batasi output agar tidak terlalu panjang
                if ($jumlah_penyelesaian % 50 == 0) {
                    echo "... (menampilkan 50 baris pertama)<br>";
                    break 3; // Keluar dari ketiga loop
                }
            }
        }
    }
}

echo "<h3>Jumlah penyelesaian : $jumlah_penyelesaian</h3>";

// Versi lengkap tanpa batasan output
echo "<h3>Ringkasan Lengkap:</h3>";
$total_penyelesaian = 0;

for ($x = 1; $x <= 23; $x++) {
    for ($y = 1; $y <= 23; $y++) {
        $z = 25 - $x - $y;
        if ($z >= 1) {
            $total_penyelesaian++;
        }
    }
}

echo "Total pasangan yang memenuhi: $total_penyelesaian<br>";

// Menampilkan beberapa contoh
echo "<h3>Contoh Pasangan:</h3>";
$contoh = 0;
for ($x = 1; $x <= 5; $x++) {
    for ($y = 1; $y <= 5; $y++) {
        $z = 25 - $x - $y;
        if ($z >= 1) {
            $contoh++;
            echo "x = $x, y = $y, z = $z<br>";
            if ($contoh >= 10) break 2;
        }
    }
}
?>