<?php
// KabiNet+ demo talep formu. Natro hosting üzerinde PHP mail() ile çalışır.
// 1) Aşağıdaki ALICI adresini talepleri almak istediğiniz e-posta ile değiştirin.
// 2) GONDEREN adresi alan adınıza ait olmalı (Natro panelinden oluşturun), aksi halde mail spam'e düşebilir.
const ALICI    = 'bilgi@matematikhocam.net';
const GONDEREN = 'noreply@matematikhocam.net';

header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok'=>false]); exit; }
if (!empty($_POST['site'])) { echo json_encode(['ok'=>true]); exit; } // bot tuzağı

function al($k, $max = 500) {
  $v = trim((string)($_POST[$k] ?? ''));
  $v = str_replace(["\r", "\0"], '', $v);
  return mb_substr($v, 0, $max);
}
$ad = al('ad', 120); $kurum = al('kurum', 160); $tel = al('tel', 40);
$eposta = al('eposta', 160); $urun = al('urun', 120); $mesaj = al('mesaj', 3000);

if ($ad === '' || $tel === '') { http_response_code(422); echo json_encode(['ok'=>false,'hata'=>'Ad ve telefon gerekli']); exit; }
if ($eposta !== '' && !filter_var($eposta, FILTER_VALIDATE_EMAIL)) $eposta = '';

$govde = "Yeni KabiNet+ demo talebi\n\n"
       . "Ad soyad : $ad\nKurum    : $kurum\nTelefon  : $tel\nE-posta  : $eposta\n"
       . "Sistem   : $urun\n\nNot:\n$mesaj\n\n"
       . "Tarih: " . date('d.m.Y H:i') . "  IP: " . ($_SERVER['REMOTE_ADDR'] ?? '') . "\n";

$basliklar = "From: KabiNet+ <" . GONDEREN . ">\r\n"
           . ($eposta ? "Reply-To: $eposta\r\n" : '')
           . "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\n";
$konu = '=?UTF-8?B?' . base64_encode("KabiNet+ demo talebi: $ad") . '?=';

$ok = @mail(ALICI, $konu, $govde, $basliklar, '-f' . GONDEREN);
if (!$ok) http_response_code(500);
echo json_encode(['ok'=>$ok]);
