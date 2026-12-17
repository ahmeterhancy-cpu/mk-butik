{{-- Özellik şeridi — üç kutu; yalnız doğru olan vaatler --}}
@php $esik = (float) config('shop.kargo.ucretsiz_esigi'); @endphp
<section class="kap bolum">
    <ul class="ozellikler">
        <li>
            @include('vitrin.parca.ikon', ['ad' => 'kamyon'])
            <div>
                <h3>{{ $esik > 0 ? 'Ücretsiz Kargo' : 'Türkiye Geneli Kargo' }}</h3>
                <p>{{ $esik > 0 ? number_format($esik, 0, ',', '.') . ' TL ve üzeri siparişlerde' : 'Edirne\'den tüm Türkiye\'ye' }}</p>
            </div>
        </li>
        <li>
            @include('vitrin.parca.ikon', ['ad' => 'kalkan'])
            <div>
                <h3>Güvenli Ödeme</h3>
                <p>Kart bilgileriniz güvenli altyapıyla korunur</p>
            </div>
        </li>
        <li>
            @include('vitrin.parca.ikon', ['ad' => 'destek'])
            <div>
                <h3>Müşteri Desteği</h3>
                <p>Sorularınız için WhatsApp ve Instagram</p>
            </div>
        </li>
    </ul>
</section>
