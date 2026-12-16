@props(['title' => config('app.name')])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>{{$title}} | {{config('app.name', 'WorkBoard')}}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])    
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('home') }}">
                Workboard
            </a>
            @auth
                {{auth()->user()->name}}
                <a href="{{ route('account.edit') }}">
                    account
                </a>
                <a href="{{route('account.password.edit')}}">
                    Change Password
                </a>
                <a href="{{ route('dashboard') }}">
                    Dashboard
                </a>
                <form action="{{route('logout')}}" method="post">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}"> Log in </a>
                <a href="{{ route('register') }}"> Register </a>
            @endauth
        </nav>
    </header>
    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif
    <main>{{ $slot }}</main>
</body>

</html>
