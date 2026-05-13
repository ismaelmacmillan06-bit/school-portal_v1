<!-- resources/views/partials/navbar.blade.php -->
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
    <div class="container">

        <!-- Logo + Nombre -->
        <a class="navbar-brand d-flex align-items-center" href="/">
            <img src="{{ asset('images/logos/logoimacf.png') }}" alt="Logo Escuela" class="logo-school me-2">
            <span class="school-name">IMA</span>
        </a>

        <!-- Botón responsive -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menú -->
        <div class="navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Talleres</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Avisos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Galería</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Contacto</a>
                </li>
            </ul>
        </div>

    </div>
</nav>