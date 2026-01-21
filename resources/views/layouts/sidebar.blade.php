<ul class="nav">
    <li class="nav-item">
        <a class="nav-link text-muted my-2" href="#" id="modeSwitcher" data-mode="dark">
            <i class="fe fe-sun fe-16"></i>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link text-muted my-2" href="#" data-bs-toggle="modal" data-bs-target=".modal-shortcut">
            <span class="fe fe-grid fe-16"></span>
        </a>
    </li>

    <li class="nav-item nav-notif">
        <a class="nav-link text-muted my-2" href="#" data-bs-toggle="modal" data-bs-target=".modal-notif">
            <span class="fe fe-bell fe-16"></span>
            <span class="dot dot-md bg-success"></span>
        </a>
    </li>

    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle text-muted pr-0" href="#" role="button" data-bs-toggle="dropdown"
            aria-expanded="false">
            <span class="avatar avatar-sm mt-2">
                <img src="{{ Auth::user()->avatar
                    ? asset('storage/' . Auth::user()->avatar)
                    : asset('tinydash/dark/assets/avatars/face-1.jpg') }}"
                    class="avatar-img rounded-circle" alt="{{ Auth::user()->name ?? 'Avatar' }}">
            </span>
        </a>



        <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" href="#">Profile</a>
            <a class="dropdown-item" href="#">Settings</a>

            <a class="dropdown-item" href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </li>
</ul>
