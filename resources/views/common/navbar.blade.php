{{-- <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ url('/') }}"> HostelHub</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link" href="{{ url('/') }}">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#rooms">Rooms</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#facilities">Facilities</a>
        </li>

        

        @guest
            
            <li class="nav-item">
              <a class="nav-link" href="{{ route('login') }}">Login</a>
            </li>

            <li class="nav-item">
              <a class="btn btn-primary ms-2" href="{{ route('register') }}">
                Register
              </a>
            </li>
        @endguest

        @auth
            
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle"
                 href="#"
                 role="button"
                 data-bs-toggle="dropdown">

                 {{ Auth::user()->name }}
              </a>

              <ul class="dropdown-menu dropdown-menu-end">
                <li class="dropdown-item text-muted">
                  {{ Auth::user()->email }}
                </li>

                <li><hr class="dropdown-divider"></li>

                
                @if(Auth::user()->role === 'admin')
                  <li>
                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                      Admin Dashboard
                    </a>
                  </li>
                @elseif(Auth::user()->role === 'student')
                  <li>
                    <a class="dropdown-item" href="{{ route('student.dashboard') }}">
                      Student Dashboard
                    </a>
                  </li>
                @elseif(Auth::user()->role === 'staff')
                  <li>
                    <a class="dropdown-item" href="{{ route('staff.dashboard') }}">
                      Staff Dashboard
                    </a>
                  </li>
                @endif

                <li><hr class="dropdown-divider"></li>

                <li>
                  <a class="dropdown-item text-danger"
                     href="#"
                     onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                     Logout
                  </a>

                  <form id="logout-form" action="{{ route('logout') }}" method="POST">
                    @csrf
                  </form>
                </li>
              </ul>
            </li>
        @endauth

      </ul>
    </div>
  </div>
</nav> --}}

 <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="{{ url('/') }}" class="logo">
                        <h1>HostelHub</h1>
                    </a>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
                      <li><a href="{{ url('/') }}" class="active">Home</a></li>
                      <li><a href="{{route ('rooms.list')}}">Rooms</a></li>
                      {{-- <li><a href="{{ route('rooms.show') }}">Room Details</a></li> --}}
                      <li><a href="{{route('contact')}}">Contact Us</a></li>
                      <li>
                     @auth
    <div class="dropdown">
        <a class="btn btn-dark dropdown-toggle text-orange"
           href="#"
           role="button"
           data-bs-toggle="dropdown"
           aria-expanded="false">
            {{ auth()->user()->name }}
        </a>

        <ul class="dropdown-menu dropdown-menu-end shadow">

            {{-- View Profile --}}
            <li>
                <a class="dropdown"
                   href="{{ route('student.dashboard') }}">
                    <i class="fa fa-user me-2 text-orange"></i>
                    View Profile
                </a>
            </li>

            

            {{-- Logout --}}
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="dropdown-item text-danger">
                        <i class="fa fa-sign-out-alt "></i>
                        Logout
                    </button>
                </form>
            </li>

        </ul>
    </div>
@else
    <a href="{{ route('login') }}" class="btn btn-orange">
        Login
    </a>
@endauth
</li>

                    {{-- <a class='menu-trigger'>
                        <span>Menu</span>
                    </a> --}}
                    <!-- ***** Menu End ***** --> 
                </nav>
            </div>
        </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <style>
    /* ================= USER DROPDOWN ================= */

.user-dropdown {
    background: #000;
    color: #ff7a00;
    border: 1px solid #ff7a00;
    padding: 8px 14px;
    border-radius: 30px;
    font-weight: 500;
    transition: all 0.2s ease;
}

.user-dropdown:hover {
    background: #ff7a00;
    color: #000;
}

.user-dropdown i {
    font-size: 18px;
}

/* Dropdown menu */
.user-dropdown-menu {
    min-width: 180px;
    padding: 6px 0;
    border-radius: 10px;
    border: none;
    background: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

/* Dropdown items */
.user-dropdown-menu .dropdown-item {
    color: #fff;
    padding: 10px 18px;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 1px;
}

/* Hover effect */
.user-dropdown-menu .dropdown-item:hover {
    background: #ff7a00;
    color: #000;
}

/* Divider */
.user-dropdown-menu .dropdown-divider {
    margin: 6px 0;
    border-color: rgba(255,255,255,0.1);
}

/* Logout color */
.logout-btn {
    color: #ff4d4d !important;
}

  </style>