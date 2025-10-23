<?php
require_once 'classes/Mamalia.php';
require_once 'classes/Orcamamalia.php';

// Membuat objek
$gajah = new Mamalia(1, "Gajah Sumatera", "Darat");
$orca = new Orcamamalia(2, "Paus Orca", "Laut", "Laut Dalam", 1000);

echo "<h3>=== Sistem Pengelolaan Hewan di Kebun Binatang ===</h3>";
$gajah->displayInfo();
$orca->displayInfo();

// Update data orca
$orca->setMaxDepth(1200);
echo "<br><b>Setelah update data kedalaman:</b><br>";
$orca->displayInfo();
?>
