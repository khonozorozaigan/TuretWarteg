<?php
// File debug sementara - hapus setelah selesai testing
$folder = __DIR__ . '/gambar/';
$files = scandir($folder);
echo "<h3>File di folder gambar/:</h3><ul>";
foreach ($files as $f) {
    if ($f == '.' || $f == '..') continue;
    $url = '/TuretCoffe/gambar/' . rawurlencode($f);
    echo "<li><img src='$url' width='80' style='vertical-align:middle;margin-right:10px;border:1px solid #ccc;'> $f</li>";
}
echo "</ul>";
echo "<h3>Query SQL yang perlu dijalankan:</h3><pre style='background:#f0f0f0;padding:10px;'>";
$produkMap = [
    'Cold_Brew_Coffee_Maker.jpg'    => 'Cold Brew Coffee Maker.jpg',
    'French_Press_Coffee_Maker.jpg' => 'French Press Coffee Maker.jpg',
    'Coffee_Grinder_Manual.jpeg'    => 'Coffee Grinder Manual.jpeg',
    'Espresso_Shot.jpg'             => 'Espresso Shot.jpg',
    'Cappuccino_Instant.jpg'        => 'Cappuccino Instant.jpg',
    'Kopi_Bubuk_Kintamani.jpg'      => 'Kopi Bubuk Kintamani.jpg',
    'Kopi_Bubuk_Toraja.jpg'         => 'Kopi Bubuk Toraja.jpg',
    'Biji_Kopi_Arabica_Gayo.jpg'    => 'Biji Kopi Arabica Gayo.jpg',
    'Biji_Kopi_Robusta_Lampung.jpg' => 'Biji Kopi Robusta Lampung.jpg',
];
foreach ($produkMap as $underscore => $spasi) {
    // Cek mana yang exist
    $existSpasi = file_exists($folder . $spasi) ? '✅ ADA' : '❌ TIDAK ADA';
    $existUnderscore = file_exists($folder . $underscore) ? '✅ ADA' : '❌ TIDAK ADA';
    echo "Spasi    ($existSpasi): $spasi\n";
    echo "Underscore ($existUnderscore): $underscore\n\n";
}
echo "</pre>";
?>
