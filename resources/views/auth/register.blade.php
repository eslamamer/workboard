<x-layouts.app title="Register">
    <x-form-errors/>
    <form action="{{route('register.store')}}" method="post" novalidate>
        @csrf
        <label for="name">Name</label>
        <input type="text" name="name" value="{{old('name')}}" id="name">
        <label for="email">Email</label>
        <input type="email" name="email" value="{{old('email')}}" id="email">
        <label for="password">Password</label>
        <input type="password" name="password" id="password">
        <label for="password_confirmation">Password Confirmation</label>
        <input type="password" name="password_confirmation" id="password_confirmation">
        <input type="submit" value="submit">
    </form>
</x-layouts.app>
