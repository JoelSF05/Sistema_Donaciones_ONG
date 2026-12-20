@extends('layouts.app')

@section('title', 'Chocolatada Navideña | ONGD UJ MAYA')
@section('body-class', 'home-page')

@section('content')
    <section class="home-hero">
        <span class="eyebrow">ONGD UJ MAYA</span>
        <h1>Chocolatada Navideña</h1>
        <p class="home-tagline">“¡Tu apoyo hará posible esta gran chocolatada!”</p>
        <div class="event-details event-details-single">
            <div class="event-column-label">Nivel Nacional - Arequipa</div>
            <article class="event-date"><span>Fecha y Hora</span><strong>26-12-26 · 10:00 am</strong></article>
            <article class="event-location"><span>Lugar</span><strong>Al costado de la comisaría de Simón Bolívar (Distrito de Bustamante y Rivero)</strong></article>
        </div>
    </section>

    <section class="home-card past-events-card">
        <div>
            <span class="eyebrow">Recuerdos de nuestra labor</span>
            <h2>Chocolatadas realizadas</h2>
        </div>
        <article class="past-event-item">
            <button type="button" class="past-event-photo" data-lightbox-src="{{ asset('images/chocolatada_19_dic.jpg') }}" data-lightbox-alt="Recuerdo de la Chocolatada Navideña del 19 de diciembre" aria-label="Ver foto más grande">
                <img src="{{ asset('images/chocolatada_19_dic.jpg') }}" alt="Recuerdo de la Chocolatada Navideña del 19 de diciembre"
                    onerror="this.hidden=true; this.nextElementSibling.hidden=false">
                <span hidden>Recuerdo de la chocolatada del 19 de diciembre</span>
                <span class="past-event-zoom-hint">Clic para ampliar</span>
            </button>
            <div class="past-event-info">
                <span class="past-event-badge">Lima - Lima Provincias</span>
                <p class="past-event-description">
                    ¡Gracias de corazón por sus donaciones! El evento se realizó con mucho éxito y pudimos compartir momentos llenos de alegría, unión y sonrisas con los niños y niñas de la comunidad.
                </p>
                <div class="past-event-meta">
                    <div class="event-date event-date-green"><span>Fecha y Hora</span><strong>19-12-26 · 9:00 am</strong></div>
                    <div class="event-location"><span>Lugar</span><strong>Rinconada Villasol, Jicamarca - Anexo 22</strong></div>
                </div>
            </div>
        </article>
    </section>

    <div class="photo-lightbox" id="photo-lightbox" hidden role="dialog" aria-modal="true" aria-label="Vista ampliada de la foto">
        <div class="photo-lightbox-backdrop" data-lightbox-close></div>
        <div class="photo-lightbox-content">
            <button type="button" class="photo-lightbox-close" data-lightbox-close aria-label="Cerrar">&times;</button>
            <img id="photo-lightbox-img" src="" alt="">
        </div>
    </div>

    <section class="home-card collection-card">
        <div>
            <span class="eyebrow">También puedes acercar tu donación</span>
            <h2>Centros de acopio</h2>
        </div>
        <div class="collection-grid">
            <article><span class="collection-city">Tacna</span>
                <p>Urb. La Virreyna Mza. A Lte. 6 (Av. Cusco)</p>
            </article>
            <article><span class="collection-city">Lima</span>
                <p>Mz L Lt 8, Cooperativa el valle 2da etapa Campoy - SJL</p>
            </article>
            <article class="collection-item-wide"><span class="collection-city">Arequipa</span>
                <p>Simón Bolívar, calle Manuel Seoane 206 (distrito de José Luis Bustamante y Rivero)</p>
            </article>
        </div>
    </section>

    <section class="home-card support-card">
        <span class="eyebrow">Cada aporte suma</span>
        <h2>Formas de apoyar</h2>
        <div class="donation-products">
            @foreach ([
                    ['name' => 'Panetones', 'image' => 'images/donaciones/paneton.jpg'],
                    ['name' => 'Leche', 'image' => 'images/donaciones/leche.jpg'],
                    ['name' => 'Chocolate', 'image' => 'images/donaciones/chocolate.jpg'],
                    ['name' => 'Juguetes', 'image' => 'images/donaciones/juguetes.jpg'],
                    ['name' => 'Ropa usable', 'image' => 'images/donaciones/ropa-usable.jpg'],
                    ['name' => 'Artículos usables', 'image' => 'images/donaciones/articulos-usables.jpg'],
                ] as $product)
                <article class="donation-product">
                    <div class="donation-product-image">
                        <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}"
                            onerror="this.hidden=true; this.nextElementSibling.hidden=false">
                        <span hidden>Imagen de {{ $product['name'] }}</span>
                    </div>
                    <h3>{{ $product['name'] }}</h3>
                </article>
            @endforeach
        </div>
        <div class="support-actions support-actions-inactive">
            <a class="button button-donate" href="{{ route('donaciones.create') }}">Donación económica directa</a>
            <a class="button" href="{{ route('donativos.create') }}">Registrar donaciones</a>
        </div>
    </section>

    <section class="home-closing">
        <p>¡Llevemos esperanza y sonrisas a los niños y niñas de poblaciones vulnerables!</p>
        <strong>¡Tu generosidad hace la diferencia!</strong>
        <span aria-hidden="true">✦</span>
    </section>

    <script>
        (function () {
            const lightbox = document.getElementById('photo-lightbox');
            const lightboxImg = document.getElementById('photo-lightbox-img');
            if (!lightbox || !lightboxImg) return;

            document.querySelectorAll('[data-lightbox-src]').forEach(function (trigger) {
                trigger.addEventListener('click', function () {
                    lightboxImg.src = trigger.getAttribute('data-lightbox-src');
                    lightboxImg.alt = trigger.getAttribute('data-lightbox-alt') || '';
                    lightbox.hidden = false;
                });
            });

            lightbox.querySelectorAll('[data-lightbox-close]').forEach(function (el) {
                el.addEventListener('click', function () {
                    lightbox.hidden = true;
                });
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !lightbox.hidden) {
                    lightbox.hidden = true;
                }
            });
        }());
    </script>

@endsection