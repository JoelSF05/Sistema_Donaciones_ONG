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

    @php
        $recuerdosChocolatada = [
            ['type' => 'image', 'src' => asset('images/chocolatada_19_dic.jpg'), 'alt' => 'Recuerdo 1 de la Chocolatada Navideña del 19 de diciembre'],
            ['type' => 'image', 'src' => asset('images/chocolatada_19_dic-2.jpg'), 'alt' => 'Recuerdo 2 de la Chocolatada Navideña del 19 de diciembre'],
            ['type' => 'image', 'src' => asset('images/chocolatada_19_dic-3.jpg'), 'alt' => 'Recuerdo 3 de la Chocolatada Navideña del 19 de diciembre'],
            ['type' => 'image', 'src' => asset('images/chocolatada_19_dic-4.jpg'), 'alt' => 'Recuerdo 4 de la Chocolatada Navideña del 19 de diciembre'],
            ['type' => 'image', 'src' => asset('images/chocolatada_19_dic-5.jpg'), 'alt' => 'Recuerdo 5 de la Chocolatada Navideña del 19 de diciembre'],
            ['type' => 'image', 'src' => asset('images/chocolatada_19_dic-6.jpg'), 'alt' => 'Recuerdo 6 de la Chocolatada Navideña del 19 de diciembre'],
            ['type' => 'video', 'src' => asset('images/chocolatada_19_dic-video.mp4'), 'alt' => 'Video recuerdo de la Chocolatada Navideña del 19 de diciembre'],
        ];
    @endphp

    <section class="home-card past-events-card">
        <div>
            <span class="eyebrow">Recuerdos de nuestra labor</span>
            <h2>Chocolatadas realizadas</h2>
        </div>
        <article class="past-event-item">
            <div class="past-event-carousel" id="past-event-carousel">
                <button type="button" class="past-event-photo" id="past-event-trigger" aria-label="Ver recuerdo más grande">
                    @foreach ($recuerdosChocolatada as $index => $item)
                        <div class="carousel-slide {{ $index === 0 ? 'is-active' : '' }}" data-slide-index="{{ $index }}">
                            @if ($item['type'] === 'video')
                                <video src="{{ $item['src'] }}" autoplay muted loop playsinline preload="metadata"></video>
                            @else
                                <img src="{{ $item['src'] }}" alt="{{ $item['alt'] }}">
                            @endif
                        </div>
                    @endforeach
                    <span class="past-event-zoom-hint">Clic para ampliar</span>
                </button>
                <div class="carousel-dots" role="tablist" aria-label="Seleccionar recuerdo">
                    @foreach ($recuerdosChocolatada as $index => $item)
                        <button
                            type="button"
                            class="carousel-dot {{ $index === 0 ? 'is-active' : '' }}"
                            data-dot-index="{{ $index }}"
                            aria-label="Ver recuerdo {{ $index + 1 }}"
                            aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                        ></button>
                    @endforeach
                </div>
            </div>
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

    <dialog class="photo-lightbox-dialog" id="photo-lightbox" aria-label="Vista ampliada del recuerdo">
        <div class="photo-lightbox-content">
            <button type="button" class="photo-lightbox-close" id="lightbox-close" aria-label="Cerrar">&times;</button>
            <button type="button" class="photo-lightbox-nav photo-lightbox-prev" id="lightbox-prev" aria-label="Anterior">&#8249;</button>
            <div class="photo-lightbox-media">
                <img id="photo-lightbox-img" src="" alt="" hidden>
                <video id="photo-lightbox-video" src="" controls playsinline hidden></video>
            </div>
            <button type="button" class="photo-lightbox-nav photo-lightbox-next" id="lightbox-next" aria-label="Siguiente">&#8250;</button>
        </div>
    </dialog>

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
            const items = @json($recuerdosChocolatada);
            const slides = Array.from(document.querySelectorAll('#past-event-carousel .carousel-slide'));
            const dots = Array.from(document.querySelectorAll('#past-event-carousel .carousel-dot'));
            const trigger = document.getElementById('past-event-trigger');
            const dialog = document.getElementById('photo-lightbox');
            const lightboxImg = document.getElementById('photo-lightbox-img');
            const lightboxVideo = document.getElementById('photo-lightbox-video');
            const closeBtn = document.getElementById('lightbox-close');
            const prevBtn = document.getElementById('lightbox-prev');
            const nextBtn = document.getElementById('lightbox-next');

            if (!items.length || !dialog) return;

            let currentIndex = 0;
            let timer = null;

            function stopLightboxVideo() {
                lightboxVideo.pause();
                lightboxVideo.currentTime = 0;
            }

            function renderCarousel() {
                slides.forEach(function (slide, idx) {
                    slide.classList.toggle('is-active', idx === currentIndex);
                });
                dots.forEach(function (dot, idx) {
                    const active = idx === currentIndex;
                    dot.classList.toggle('is-active', active);
                    dot.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
            }

            function renderModal() {
                const item = items[currentIndex];
                stopLightboxVideo();

                if (item.type === 'video') {
                    lightboxImg.hidden = true;
                    lightboxVideo.src = item.src;
                    lightboxVideo.hidden = false;
                } else {
                    lightboxVideo.hidden = true;
                    lightboxVideo.removeAttribute('src');
                    lightboxImg.src = item.src;
                    lightboxImg.alt = item.alt || '';
                    lightboxImg.hidden = false;
                }
            }

            function goTo(index) {
                currentIndex = (index + items.length) % items.length;
                renderCarousel();
                if (dialog.open) {
                    renderModal();
                }
            }

            function startAutoplay() {
                stopAutoplay();
                timer = window.setInterval(function () {
                    if (!dialog.open) {
                        goTo(currentIndex + 1);
                    }
                }, 4000);
            }

            function stopAutoplay() {
                if (timer !== null) {
                    window.clearInterval(timer);
                    timer = null;
                }
            }

            dots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    goTo(Number(dot.getAttribute('data-dot-index')));
                    startAutoplay();
                });
            });

            trigger.addEventListener('click', function () {
                stopAutoplay();
                renderModal();
                dialog.showModal();
            });

            function closeDialog() {
                stopLightboxVideo();
                if (dialog.open) {
                    dialog.close();
                }
            }

            closeBtn.addEventListener('click', closeDialog);
            prevBtn.addEventListener('click', function () { goTo(currentIndex - 1); });
            nextBtn.addEventListener('click', function () { goTo(currentIndex + 1); });

            dialog.addEventListener('click', function (event) {
                if (event.target === dialog) {
                    closeDialog();
                }
            });

            dialog.addEventListener('close', function () {
                stopLightboxVideo();
                startAutoplay();
            });

            document.addEventListener('keydown', function (event) {
                if (!dialog.open) return;
                if (event.key === 'ArrowLeft') {
                    event.preventDefault();
                    goTo(currentIndex - 1);
                } else if (event.key === 'ArrowRight') {
                    event.preventDefault();
                    goTo(currentIndex + 1);
                }
            });

            startAutoplay();
        }());
    </script>

@endsection