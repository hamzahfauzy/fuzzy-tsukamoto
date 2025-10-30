<?php

use Dotenv\Dotenv;
use Libs\Web\Session;

session_start();

require 'vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__ . '//../');
$dotenv->safeLoad();

function isFile($fileName)
{
    return !is_array($fileName) && get_class($fileName) == 'Libs\\System\\File';
}

function app($key, $default = null)
{
    $config = config('app');
    return isset($config[$key]) ? $config[$key] : $default;
}

function env($key, $default = null)
{
    return isset($_ENV[$key]) ? $_ENV[$key] : (isset($_SERVER[$key]) ? $_SERVER[$key] : $default);
}

function config($key)
{
    $file =  'config/' . $key .'.php';

    if(file_exists($file))
    {
        return require $file;
    }

    return [];
}

function sessionRequired()
{
    if(!isset($_SESSION['user_id']))
    {
        header('location: /login');
        die;
    }
}

function loadFile($path, $additionalCode = null)
{
    require $path .'.php';
}

function auth()
{
    return Session::get('auth');
}

// ===========================================
// 1️⃣ Fungsi Keanggotaan Fuzzy
// ===========================================
function rendah($x, $a, $b) {
    if ($x <= $a) return 1;
    elseif ($x >= $b) return 0;
    else return ($b - $x) / ($b - $a);
}

function sedang($x, $a, $b, $c) {
    if ($x <= $a || $x >= $c) return 0;
    elseif ($x == $b) return 1;
    elseif ($x > $a && $x < $b) return ($x - $a) / ($b - $a);
    else return ($c - $x) / ($c - $b);
}

function tinggi($x, $a, $b) {
    if ($x <= $a) return 0;
    elseif ($x >= $b) return 1;
    else return ($x - $a) / ($b - $a);
}

// ===========================================
// 2️⃣ Fuzzifikasi — derajat keanggotaan
// ===========================================
function fuzzifikasi($selisih, $volume, $frekuensi) {
    $fuzzy = [];

    // --- Volatilitas (Semakin tinggi, semakin berisiko)
    $fuzzy['vol_rendah'] = rendah($selisih, 0, 200);
    $fuzzy['vol_sedang'] = sedang($selisih, 150, 300, 450);
    $fuzzy['vol_tinggi'] = tinggi($selisih, 400, 600);

    // --- Volume (Semakin tinggi, semakin baik)
    $fuzzy['volu_rendah'] = rendah($volume, 0, 3000000);
    $fuzzy['volu_sedang'] = sedang($volume, 2000000, 5000000, 8000000);
    $fuzzy['volu_tinggi'] = tinggi($volume, 7000000, 10000000);

    // --- Frekuensi (Semakin tinggi, semakin baik)
    $fuzzy['freq_rendah'] = rendah($frekuensi, 0, 500);
    $fuzzy['freq_sedang'] = sedang($frekuensi, 400, 1000, 1600);
    $fuzzy['freq_tinggi'] = tinggi($frekuensi, 1500, 2000);

    return $fuzzy;
}

// ===========================================
// 3️⃣ Rule Base (Aturan Fuzzy Tsukamoto)
// ===========================================
// Format: [volatilitas, volume, frekuensi, output (risk)]
// $rules = [
//     ['rendah', 'tinggi', 'tinggi', 'low'],
//     ['sedang', 'tinggi', 'tinggi', 'medium'],
//     ['sedang', 'sedang', 'sedang', 'medium'],
//     ['tinggi', 'rendah', 'rendah', 'high'],
//     ['tinggi', 'sedang', 'sedang', 'high'],
//     ['rendah', 'sedang', 'tinggi', 'low'],
// ];

// ===========================================
// 4️⃣ Fungsi inferensi dan defuzzifikasi Tsukamoto
// ===========================================
function hitungFuzzyTsukamoto($selisih, $volume, $frekuensi, $rules) {

    // Fuzzifikasi
    $μ = fuzzifikasi($selisih, $volume, $frekuensi);

    $hasil_rule = [];
    $sum_μz = 0;
    $sum_μ = 0;

    foreach ($rules as $rule) {
        [$v, $volu, $freq, $output] = $rule;

        // Ambil nilai μ tiap variabel berdasarkan rule
        $μ_v = $μ['vol_' . strtolower($v)];
        $μ_volu = $μ['volu_' . strtolower($volu)];
        $μ_freq = $μ['freq_' . strtolower($freq)];

        // Operator AND → ambil nilai minimum
        $α = min($μ_v, $μ_volu, $μ_freq);

        // Fungsi keanggotaan output (z) Tsukamoto → monoton
        if ($output === 'low') {
            // Risiko rendah → z naik (0–40)
            $z = 40 - ($α * 40);
        } elseif ($output === 'medium') {
            // Risiko sedang → z di tengah (40–70)
            $z = 70 - ($α * 30);
        } else {
            // Risiko tinggi → z tinggi (70–100)
            $z = 100 - ($α * 30);
        }

        $sum_μz += $α * $z;
        $sum_μ += $α;

        $hasil_rule[] = [
            'rule' => $rule,
            'α' => $α,
            'z' => $z,
        ];
    }

    $z_final = $sum_μ > 0 ? $sum_μz / $sum_μ : 0;

    // Klasifikasi hasil
    if ($z_final < 40) $kategori = 'High Risk';
    elseif ($z_final < 70) $kategori = 'Medium Risk';
    else $kategori = 'Low Risk';

    return [
        'nilai' => round($z_final, 2),
        'kategori' => $kategori,
        'detail' => $hasil_rule,
    ];
}