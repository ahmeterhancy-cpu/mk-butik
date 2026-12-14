@extends('layout.vitrin')

@section('baslik', 'İletişim — ' . config('shop.ad'))
@section('aciklama', 'MK Butik online butik — WhatsApp, telefon ve Instagram üzerinden bize ulaşın. Siparişler kargo ile Türkiye geneline gönderilir.')

@section('icerik')
@include('vitrin.parca.sayfa-basi', ['baslik' => 'İletişim'])

@php
    $adres = config('shop.satici.adres');
    $telefon = config('shop.satici.telefon');
    $eposta = config('shop.satici.eposta');
    $saatler = config('shop.iletisim.calisma_saatleri');
    $wa = \App\Support\Iletisim::whatsappBaglanti();
    $waGosterim = \App\Support\Iletisim::whatsappGosterim();
    $esik = (float) config('shop.kargo.ucretsiz_esigi');
@endphp

<div class="kap iletisim-sayfa">

    <div class="iletisim-duzen">

        {{-- Sol: ulaşma yolları --}}
        <div class="iletisim-kanallar">
            <p class="iletisim-giris">
                Beden, stok ve kargo sorularınız için en hızlı yanıtı
                WhatsApp’tan alırsınız.
            </p>

            @if ($wa)
                <div class="iletisim-kart">
                    <span class="iletisim-ikon">@include('vitrin.parca.ikon', ['ad' => 'destek'])</span>
                    <div>
                        <h2>WhatsApp</h2>
                        <p><a href="{{ $wa }}" target="_blank" rel="noopener noreferrer">{{ $waGosterim }}</a></p>
                        <p class="iletisim-not">Mesajınıza en kısa sürede dönüş yapılır.</p>
                    </div>
                </div>
            @endif

            @if ($telefon)
                <div class="iletisim-kart">
                    <span class="iletisim-ikon">@include('vitrin.parca.ikon', ['ad' => 'telefon'])</span>
                    <div>
                        <h2>Telefon</h2>
                        <p><a href="tel:{{ preg_replace('/\D/', '', $telefon) }}">{{ $telefon }}</a></p>
                    </div>
                </div>
            @endif

            @if ($eposta)
                <div class="iletisim-kart">
                    <span class="iletisim-ikon">@include('vitrin.parca.ikon', ['ad' => 'eposta'])</span>
                    <div>
                        <h2>E-posta</h2>
                        <p><a href="mailto:{{ $eposta }}">{{ $eposta }}</a></p>
                    </div>
                </div>
            @endif

            @if ($saatler)
                <div class="iletisim-kart">
                    <span class="iletisim-ikon">@include('vitrin.parca.ikon', ['ad' => 'saat'])</span>
                    <div>
                        <h2>Çalışma saatleri</h2>
                        <p>{{ $saatler }}</p>
                    </div>
                </div>
            @endif

            <div class="iletisim-kart">
                <span class="iletisim-ikon">@include('vitrin.parca.ikon', ['ad' => 'instagram'])</span>
                <div>
                    <h2>Instagram</h2>
                    <p>
                        <a href="https://instagram.com/{{ config('shop.sosyal.instagram') }}"
                           rel="noopener noreferrer" target="_blank">
                            &#64;{{ config('shop.sosyal.instagram') }}
                        </a>
                    </p>
                </div>
            </div>
        </div>

        {{-- Sağ: fiziksel mağaza yok — yalnızca online satış --}}
        <div class="iletisim-online">
            <span class="iletisim-ikon">@include('vitrin.parca.ikon', ['ad' => 'sepet'])</span>
            <h2>Yalnızca online satış</h2>
            <p>
                MK Butik bir online butiktir; fiziksel mağazamız bulunmuyor.
                Tüm siparişler bu site üzerinden alınır ve kargo ile adresinize gönderilir.
            </p>
            <ul>
                <li>Türkiye’nin her yerine kargo</li>
                @if ($esik > 0)
                    <li>{{ number_format($esik, 0, ',', '.') }} TL ve üzeri siparişlerde kargo ücretsiz</li>
                @endif
                <li>Teslimden sonra {{ config('shop.cayma_hakki_gun') }} gün içinde iade ve değişim</li>
                <li>Güvenli ödeme</li>
            </ul>
            <a class="dugme" href="{{ url('/koleksiyonlar') }}">Alışverişe başla</a>
        </div>
    </div>

    {{-- Sipariş sorularını doğru yere yönlendir --}}
    <div class="iletisim-yonlendirme">
        <a class="yonlendirme-kart" href="{{ route('order.lookup.form') }}">
            <span>Siparişimi sorgula</span>
            <small>Sipariş numarası ve e-posta ile durumu görün.</small>
        </a>
        <a class="yonlendirme-kart" href="{{ url('/sayfa/iade-degisim') }}">
            <span>İade ve değişim</span>
            <small>Beden tutmadıysa nasıl ilerleyeceğinizi anlatır.</small>
        </a>
        <a class="yonlendirme-kart" href="{{ url('/sayfa/mesafeli-satis') }}">
            <span>Mesafeli satış sözleşmesi</span>
            <small>Satış koşulları ve cayma hakkı.</small>
        </a>
    </div>

    @if (config('shop.satici.unvan') || $adres)
        <div class="iletisim-satici">
            <h2>Satıcı bilgileri</h2>
            <p>
                @if (config('shop.satici.unvan'))
                    {{ config('shop.satici.unvan') }}<br>
                @endif
                @if ($adres)
                    İşletme adresi (ziyarete açık değildir): {{ $adres }}<br>
                @endif
                @if (config('shop.satici.mersis'))
                    MERSİS: {{ config('shop.satici.mersis') }}<br>
                @endif
                @if (config('shop.satici.vergi_no'))
                    Vergi No: {{ config('shop.satici.vergi_no') }}
                    ({{ config('shop.satici.vergi_dairesi') }})
                @endif
            </p>
        </div>
    @endif
</div>
@endsection
