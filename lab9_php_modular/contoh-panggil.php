<?php
require_once __DIR__ . '/helpers.php';
echo formatRupiah(150000) . "<br>";
echo e('<script>alert("uji")</script>');
echo "<br>100 C = " . konversiCelciusKeFahrenheit(100) . " F<br>";
echo "Nilai 80 = " . tentukanStatusNilai(80) . "<br>";
echo "Total: " . formatRupiah(hitungTotal(25000, 3)) . "<br>";
?>