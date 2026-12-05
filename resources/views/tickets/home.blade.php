<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('/css/bootstrap.css') }}">
    <title>Document</title>
</head>
<body>
    <div>
        <header class="p-3 bg-dark text-white">
           <ul class="nav col-12 col-lg-auto me-lg-auto mb-2  mb-md-0">
                <li>
                    <a href="{{ route('home') }}" class="nav-link px-2 text-primary">Home</a>
                </li>
                            
                <li>
                    <a href="{{ route( 'tickets.create' ) }}" class="nav-link px-2 text-white">Open New Ticket</a>
                </li>
                <li>
                    <a href="{{ route( 'tickets.status' ) }}" class="nav-link px-2 text-white">View Status</a>
                </li>
            </ul>
            @if (Route::has('login'))
                <div class="text-end">
                    @auth
                        <a href="{{ route('tickets.status') }}">
                            <button type="button" class="btn btn-outline-light me-2">View Status</button>
                        </a>

                        <a method="POST" href="{{ route('logout') }}">
                            <button type="button"  class="btn btn-outline-light me-2">Logout</button>
                        </a>
                    @else
                        
                        <a href="{{ route('login') }}">
                            <button type="button" class="btn btn-outline-light me-2">Login</button>
                        </a>

                        {{-- @chisel-registration --}}
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}">
                                    <button type="button" class="btn btn-warning">Sign-up</button>
                                </a>
                            @endif
                        {{-- @end-chisel-registration --}}
                    @endauth
                </div>
            @endif
        </header>     
    </div>
    <div >
        @yield('content')
    </div>
<script src="{{ asset('/js/bootstrap.bunndle.js')}}"></script>
</body>
</html>