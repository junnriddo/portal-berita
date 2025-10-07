<div class="container-fluid bg-faded fh5co_padd_mediya padding_786">
    <div class="container padding_786">
        <nav class="navbar navbar-toggleable-md navbar-light">
            <button class="navbar-toggler navbar-toggler-right mt-3" type="button" data-toggle="collapse"
                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="fa fa-bars"></span>
            </button>
            <a class="navbar-brand" href="/">
                <img src="{{ asset('template/images/logo.png') }}" alt="img" style="width: 100px;" />
            </a>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    
                    {{-- Menu umum --}}
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home <span class="sr-only">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/about">About</a>
                    </li>

                    {{-- Menu berdasarkan role --}}
                    @auth
                        @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
        <a class="nav-link" href="{{ route('users.index') }}">Users</a>
    </li>

                            <li class="nav-item">
                                <a class="nav-link" href="/categories">Kategori</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="dropdownMenuButton2" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">Berita</a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink_1">
                                    <a class="dropdown-item" href="/news">Tampil Berita</a>
                                    <a class="dropdown-item" href="/news/create">Tambah Berita</a>
                                </div>
                            </li>

                        @elseif(auth()->user()->role === 'editor')
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="dropdownMenuButton2" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">Berita</a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink_1">
                                    <a class="dropdown-item" href="/news">Tampil Berita</a>
                                    <a class="dropdown-item" href="/news/create">Tambah Berita</a>
                                </div>
                            </li>

                        @else
                            {{-- Member biasa --}}
                            <li class="nav-item">
                                <a class="nav-link" href="/news">Berita</a>
                            </li>
                        @endif
                    @endauth

                    {{-- Menu guest --}}
                    @guest
                        <li class="nav-item">
                            <a class="nav-link bg-primary" href="/login">
                                <span class="text-white">Login</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link bg-primary" href="/register">
                                <span class="text-white">Register</span>
                            </a>
                        </li>
                    @endguest

                    {{-- Logout --}}
                    @auth
                        <a class="nav-link bg-danger" href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"> 
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    @endauth

                </ul>
            </div>
        </nav>
    </div>
</div>
