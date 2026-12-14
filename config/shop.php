<?php

/*
 * Magaza ayarlari.
 *
 * TUZAK: config onbellegi (`artisan optimize`) sonrasi Laravel .env dosyasini
 * HIC yuklemez. config/ disindaki her env() cagrisi null doner. Bu yuzden
 * .env'den okunan her deger BU dosyadan gecmek zorunda; uygulama kodu
 * daima config('shop.*') kullanir, asla env().
 */

return [

    // Kimlik
    'ad' => env('SHOP_AD', 'MK Butik'),
    'slogan' => env('SHOP_SLOGAN', 'by Merve Kuş'),

    /*
     * Demo icerigin canliya yuklenmesine acik izin. DemoSeeder canlida
     * kendini kilitler; vitrini gercek urunler gelmeden doldurmak icin
     * .env'ye DEMO_SEED_IZIN=true yazilir ve is bitince KALDIRILIR.
     * Deger config'ten okunur: onbellege alinmis ayarda env() null doner.
     */
    'demo_seed_izin' => (bool) env('DEMO_SEED_IZIN', false),
    'alan_adi' => env('SHOP_ALAN_ADI', ''),

    // Para birimi — satis bolgesi Turkiye
    'para_birimi' => 'TRY',
    'para_simgesi' => '₺',

    /*
     * Kargo: tek ucret + ucretsiz esigi.
     *
     * Para her yerde TL cinsinden decimal(10,2) tutulur — varyant fiyati,
     * siparis toplami ve burasi ayni birimde olmak ZORUNDA. Kurus/TL
     * karisimi sessiz 100 kat hatalara yol acar.
     */
    'kargo' => [
        'ucret' => (float) env('SHOP_KARGO_UCRET', 99.00),
        'ucretsiz_esigi' => (float) env('SHOP_KARGO_UCRETSIZ_ESIGI', 2000.00),
        'firma' => env('SHOP_KARGO_FIRMA', ''),
    ],

    // Yeni siparis bildiriminin gidecegi magaza adresi (bos ise gonderilmez)
    'siparis_bildirim_epostasi' => env('SHOP_SIPARIS_BILDIRIM', ''),

    // Stok
    'dusuk_stok_esigi' => (int) env('SHOP_DUSUK_STOK_ESIGI', 3),

    // 6502 sayili kanun / Mesafeli Sozlesmeler Yonetmeligi
    'cayma_hakki_gun' => 14,

    /*
     * Iletisim kanallari. WhatsApp numarasi yerel bicimde yazilabilir
     * (05551800206); App\Support\Iletisim uluslararasi bicime cevirir.
     * Fiziksel magaza yok (yalnizca online satis): harita ve calisma saati gosterilmez.
     */
    'iletisim' => [
        'whatsapp' => env('SHOP_WHATSAPP', '05423321746'),
        'whatsapp_mesaj' => env('SHOP_WHATSAPP_MESAJ', 'Merhaba, MK Butik hakkinda bilgi almak istiyorum.'),
        'calisma_saatleri' => env('SHOP_CALISMA_SAATLERI', ''),
    ],

    // Sosyal
    'sosyal' => [
        'instagram' => env('SHOP_INSTAGRAM', 'by_mervekus'),
    ],

    // Satici bilgileri — yasal metinlerde ve faturada gorunur
    'satici' => [
        'unvan' => env('SHOP_SATICI_UNVAN', ''),
        'adres' => env('SHOP_SATICI_ADRES', 'Şükrüpaşa Mahallesi — Edirne/Merkez'),
        'telefon' => env('SHOP_SATICI_TELEFON', '0542 332 17 46'),
        'eposta' => env('SHOP_SATICI_EPOSTA', ''),
        'mersis' => env('SHOP_SATICI_MERSIS', ''),
        'vergi_dairesi' => env('SHOP_SATICI_VERGI_DAIRESI', ''),
        'vergi_no' => env('SHOP_SATICI_VERGI_NO', ''),
    ],

    // Bakim perdesi
    'bakim_modu' => (bool) env('SHOP_BAKIM_MODU', false),

];
