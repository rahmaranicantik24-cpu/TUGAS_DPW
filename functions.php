<?php
function formatRupiah($angka) {
    return "Rp" . number_format($angka, 0, ",", ".");
}

function singkatDeskripsi($teks, $panjang) {
    if (strlen($teks) <= $panjang) {
        return $teks;
    }
    return substr($teks, 0, $panjang) . '...';
}