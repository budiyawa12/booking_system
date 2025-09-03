<header id="header">
    <div class="logo">
        <span>
            <img class="rounded-circle" src="{{ asset('uploads/logo.jpg')  }}" style="width:70px;height:70px">
        </span>
        
        {{-- <span class="icon fa-gem"></span> --}}
    </div>
    
    <div class="content">
        <div class="inner">
            <h1>Booking</h1>
            <p>Lapangan Tenis/Futsal<br />
            Office & Apartement The Boulevard<br />
            Jalan Fachrudin Raya No.5,<br /> 
            Tanah Abang - Jakarta Pusat
        </p>
        </div>
    </div>

    <nav>
        <ul>
            {{-- <li><a href="#book_list">Booked</a></li> --}}

            @if (Route::has('login'))

                @auth
                    <li><a href="#book_list">Booked</a></li>
                    <li><a href="{{ route('user.booking') }}">Booking</a></li>
                    <li><a href={{ route('user.propile') }}>Propile</a></li>
                    <li><a href="{{ route('log_out') }}">Logout</a></li>
                    @else
                        {{-- <li><a href="#about">About</a></li> --}}
                        <li><a href="{{ route('admin.login') }}">Get Started</a></li>
                        {{-- <li><a href="{{ url('/login') }}">Login</a></li> --}}
                        {{-- <li><a href="{{ url('/register') }}">Daftar</a></li> --}}
                        {{-- <li><a href="{{ route('admin.Register') }}">Daftar</a></li>     --}}
                @endauth
            @endif
        </ul>
    </nav>
</header>