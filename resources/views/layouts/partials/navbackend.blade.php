
<nav class="navbar bg-light fixed-top">
    <div class="container-fluid">

        <a class="navbar-brand" href="#">PBW TI A | Backend</a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasNavbar"
            aria-controls="offcanvasNavbar">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end" tabindex="-1"
            id="offcanvasNavbar"
            aria-labelledby="offcanvasNavbarLabel">

            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasNavbarLabel">
                    PBW TI A
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
            </div>

            <div class="offcanvas-body">

                <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('mahasiswa') }}">
                            Data Mahasiswa
                        </a>
                    </li>

                    {{-- Logout --}}
                    <li class="nav-item mt-3">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                class="nav-link text-danger"
                                style="border: none; background: none; cursor: pointer;">
                                <i class="bi bi-box-arrow-right"></i>
                                Logout
                            </button>
                        </form>
                    </li>

                </ul>

                <form class="d-flex mt-3" role="search">
                    <input class="form-control me-2"
                        type="search"
                        placeholder="Search"
                        aria-label="Search">

                    <button class="btn btn-outline-success" type="submit">
                        Search
                    </button>
                </form>

            </div>
        </div>
    </div>
</nav>
