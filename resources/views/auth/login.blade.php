<x-layouts.app title="Login">
    <x-form-errors/>
    <form action="{{route('login.store')}}" method="post">
        @csrf
        <label for="email">Email</label>
        <input  type="text" name="email" value="{{old('email')}}" id="email">
        <label for="password">Password</label>
        <input type="password" name="password" id="password">
        <label for="remember">Remember Me</label>
        <input type="checkbox" name="remember" id="remember" value="1"> 
        <input type="submit" value="login">       
    </form>
</x-layouts.app>