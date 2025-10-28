<?php
/**
 * Sanitasi input untuk mencegah XSS
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validasi input tidak kosong
 */
function validate_required($value) {
    return !empty(trim($value));
}

/**
 * Validasi format angka
 */
function validate_numeric($value) {
    return is_numeric($value) && $value >= 0;
}

/**
 * Validasi format harga
 */
function validate_price($value) {
    return is_numeric($value) && $value >= 0;
}

/**
 * Validasi panjang string
 */
function validate_length($value, $min = 1, $max = 255) {
    $length = strlen(trim($value));
    return $length >= $min && $length <= $max;
}

/**
 * Validasi format kode barang (alfanumerik)
 */
function validate_kode_barang($value) {
    return preg_match('/^[A-Z0-9]+$/', $value);
}

/**
 * Set flash message untuk notifikasi
 */
function set_flash($key, $message, $type = 'success') {
    if (!isset($_SESSION)) {
        session_start();
    }
    $_SESSION['flash'][$key] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Get dan hapus flash message
 */
function get_flash($key) {
    if (!isset($_SESSION)) {
        session_start();
    }
    if (isset($_SESSION['flash'][$key])) {
        $flash = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $flash;
    }
    return null;
}

/**
 * Format harga ke format Rupiah
 */
function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Format tanggal ke format Indonesia
 */
function format_tanggal($tanggal) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $timestamp = strtotime($tanggal);
    $hari = date('d', $timestamp);
    $bulan_angka = date('n', $timestamp);
    $tahun = date('Y', $timestamp);
    $jam = date('H:i', $timestamp);
    
    return $hari . ' ' . $bulan[$bulan_angka] . ' ' . $tahun . ' ' . $jam;
}

/**
 * Redirect ke halaman tertentu
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Cek apakah request adalah POST
 */
function is_post() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Get value dari POST
 */
function post($key, $default = '') {
    return isset($_POST[$key]) ? sanitize($_POST[$key]) : $default;
}

/**
 * Get value dari GET
 */
function get_param($key, $default = '') {
    return isset($_GET[$key]) ? sanitize($_GET[$key]) : $default;
}
