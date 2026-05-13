<section class="hero-slider">
    <div id="mainSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">

        <!-- Indicadores -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="2"></button>
        </div>

        <!-- Slides -->
        <div class="carousel-inner">

            <!-- Slide 1 -->
            <div class="carousel-item active">
                <img src="{{ asset('images/sliders/slider1.jpg') }}" class="d-block w-100 slider-image" alt="Slide 1">

                <div class="carousel-overlay"></div>

                <div class="carousel-caption custom-caption">
                    <h1>Inscripciones Abiertas 2026</h1>
                    <p>Forma parte de una educación que impulsa el futuro.</p>
                    <a href="#" class="btn btn-warning btn-lg">Conoce Más</a>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <img src="{{ asset('images/sliders/slider2.jpg') }}" class="d-block w-100 slider-image" alt="Slide 2">

                <div class="carousel-overlay"></div>

                <div class="carousel-caption custom-caption">
                    <h1>Excelencia Académica</h1>
                    <p>Programas educativos, talleres y formación integral.</p>
                    <a href="#" class="btn btn-warning btn-lg">Nuestros Talleres</a>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
                <img src="{{ asset('images/sliders/slider3.jpg') }}" class="d-block w-100 slider-image" alt="Slide 3">

                <div class="carousel-overlay"></div>

                <div class="carousel-caption custom-caption">
                    <h1>Eventos y Comunidad</h1>
                    <p>Construimos experiencias que inspiran.</p>
                    <a href="#" class="btn btn-warning btn-lg">Galería</a>
                </div>
            </div>

        </div>

        <!-- Flechas -->
        <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>
</section>