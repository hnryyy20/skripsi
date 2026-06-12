<?php

// Path ke folder projek Laravel kamu, sesuaikan jika perlu
$basePath = __DIR__;  // jika file ini ada di root projek Laravel, ganti jika beda

// Jalankan perintah artisan untuk bersihkan cache
exec('php ' . $basePath . '/artisan config:clear', $output1, $return1);
exec('php ' . $basePath . '/artisan cache:clear', $output2, $return2);
exec('php ' . $basePath . '/artisan route:clear', $output3, $return3);
exec('php ' . $basePath . '/artisan view:clear', $output4, $return4);

// Tampilkan hasil
echo "Config Clear Output:\n" . implode("\n", $output1) . "\n";
echo "Cache Clear Output:\n" . implode("\n", $output2) . "\n";
echo "Route Clear Output:\n" . implode("\n", $output3) . "\n";
echo "View Clear Output:\n" . implode("\n", $output4) . "\n";

// Cek status
if ($return1 === 0 && $return2 === 0 && $return3 === 0 && $return4 === 0) {
    echo "Cache berhasil dibersihkan!";
} else {
    echo "Ada error saat membersihkan cache.";
}
