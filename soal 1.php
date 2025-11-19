<?php
// Form input
echo "<h2>Simulasi Tabungan Bank</h2>";
echo "<form method='post'>";
echo "Saldo Awal: <input type='number' name='saldo_awal' value='1000000'><br>";
echo "Jangka Waktu (bulan): <input type='number' name='bulan' value='12'><br>";
echo "<input type='submit' value='Hitung'>";
echo "</form>";

if ($_POST) {
    $saldo = $_POST['saldo_awal'];
    $n = $_POST['bulan'];
    $biaya_admin = 9000;
    
    echo "<h3>Hasil Simulasi:</h3>";
    echo "Saldo Awal: Rp " . number_format($saldo, 0, ',', '.') . "<br>";
    echo "Jangka Waktu: $n bulan<br><br>";
    
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Bulan</th><th>Saldo Awal</th><th>Bunga</th><th>Biaya Admin</th><th>Saldo Akhir</th></tr>";
    
    for ($i = 1; $i <= $n; $i++) {
        $saldo_awal_bulan = $saldo;
        
        // Hitung bunga berdasarkan saldo
        if ($saldo < 1100000) {
            $bunga = $saldo * 0.03 / 12; // 3% per tahun, dibagi 12 bulan
        } else {
            $bunga = $saldo * 0.04 / 12; // 4% per tahun, dibagi 12 bulan
        }
        
        // Hitung saldo akhir bulan
        $saldo_akhir = $saldo + $bunga - $biaya_admin;
        
        echo "<tr>";
        echo "<td>$i</td>";
        echo "<td>Rp " . number_format($saldo_awal_bulan, 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($bunga, 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($biaya_admin, 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($saldo_akhir, 0, ',', '.') . "</td>";
        echo "</tr>";
        
        $saldo = $saldo_akhir; // Update saldo untuk bulan berikutnya
    }
    
    echo "</table>";
    
    echo "<br><strong>Saldo Akhir setelah $n bulan: Rp " . number_format($saldo, 0, ',', '.') . "</strong>";
}
?>