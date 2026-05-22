<nav class="navbar navbar-expand-lg navbar-dark top-navbar shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            📚 Book Management
        </a>
        <button class="navbar-toggler"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse"
             id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard')?'active':'' }}"
                       href="{{route('dashboard')}}">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('books.*')?'active':'' }}"
                       href="{{route('books.index')}}">
                        Books
                    </a>
                </li>
            </ul>
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle"
                        data-bs-toggle="dropdown">
                    {{ Auth::user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item"
                           href="{{route('profile.edit')}}">
                            Profile
                        </a>
                    </li>
                    <li>
                        <form action="{{route('logout')}}"
                              method="POST">
                            @csrf
                            <button class="dropdown-item">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
