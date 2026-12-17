# MK Butik — canlıya alma (mkbutik.com)

Ayrıntılı anlatım ve sorun giderme: `DEPLOY.md`. Bu dosya MK Butik'e özel kısa liste.

## Hazır olanlar (depoda)
- `.cpanel.yml` artık hesap adından bağımsız (`$HOME`). Uygulama `public_html/mk_app/` altına gider.
- `.env.production.example` MK Butik değerleriyle dolu; gizli değerler boş.
- Derlenmiş CSS/JS (`public/build`) depoda.

## Sizden gerekenler (cPanel hesabı açıldığında)
1. cPanel'de **MySQL veritabanı + kullanıcı** oluşturun (kullanıcıyı veritabanına tüm yetkiyle ekleyin).
2. **Git Version Control → Create**: Clone URL `https://github.com/ahmeterhancy-cpu/mk-butik.git`
   (depo **private**: ya cPanel'de SSH deploy key ekleyin ya da depoyu geçici olarak public yapın).
   Dal: `main`.
3. Dosya Yöneticisi → `public_html/mk_app/.env` oluşturun (`.env.production.example` içeriğinden):
   `APP_KEY` (`php artisan key:generate --show`), `DB_*`, `MAIL_*`, `SHOP_SATICI_*`, `PAYTR_*`.
4. Git Version Control → Manage → **Deploy HEAD Commit**.
5. Alan adı `mkbutik.com` bu hesabın ana alan adı değilse **Domains** bölümünden `public_html`'e yöneltin; **SSL** (AutoSSL) etkinleştirin.
6. Yönetici hesabı: `php artisan zeys:yonetici --ad="..." --eposta="..."` (komut adı eski kaldı, çalışır).
7. Cron: `cd $HOME/public_html/mk_app && php artisan schedule:run >> /dev/null 2>&1` (dakikada bir).
8. PayTR panelinde callback: `https://mkbutik.com/paytr/callback`. Canlıya geçerken `PAYTR_TEST_MODE=0`.

## Kontrol
- `https://mkbutik.com/mk_app/.env` → **403** dönmeli (200 ise `.env` açıkta!).
- Ana sayfa, `/admin`, bir ürün, sepet, ödeme (test modunda) açılıyor mu.
- Demo ürün/koleksiyonlar canlıda gerçek değildir: `DemoSeeder` çalıştırmayın, ürünleri panelden girin.
