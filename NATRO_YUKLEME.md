# KabiNet+ tanıtım sitesi: Natro'ya yükleme

Dosyalar:
- `index.html`: sitenin tamamı (tek dosya)
- `iletisim.php`: demo talep formunu e-postanıza gönderir

## Adımlar
1. Natro müşteri paneli → Hosting → matematikhocam.net → **Dosya Yöneticisi** (cPanel/Plesk).
2. `public_html` (Plesk'te `httpdocs`) klasörünü açın. Eski siteyi yedekleyin
   (klasörü zip'leyip indirin), eski `index.*` dosyalarını kaldırın.
3. `index.html` ve `iletisim.php` dosyalarını bu klasöre yükleyin.
4. `iletisim.php` dosyasını düzenleyip en üstteki `ALICI` ve `GONDEREN`
   adreslerini kendi adreslerinizle değiştirin. GONDEREN adresini Natro panelinden
   e-posta hesabı olarak oluşturun.
5. https://www.matematikhocam.net/ adresini açıp formu bir kez deneyin.
