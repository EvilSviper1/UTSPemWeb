<header>
    <nav class="navbar navbar-expand-lg bg-body-tertiary py-1">
        <div class="container-fluid px-3">
            <a class="navbar-brand fs-6 me-4" href="{{ route('members.index') }}">UTS Pem Web</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link{{ request()->routeIs('members.index') ? ' active' : '' }}"
                            href="{{ route('members.index') }}" @if (request()->routeIs('members.index')) aria-current="page" @endif>
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('members.index') }}#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link small text-body-secondary">
                            Project Manager: Daniel Albert Miswanto (24010410010)
                        </span>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link small text-body-secondary">
                            Project Collaborator: Muhammad Rafel Abdullah Djafar (24010410001)
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
