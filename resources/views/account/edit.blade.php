<x-layouts.app title="Account">
    <x-form-errors/>
    <form action="{{route('account.update')}}" method="post">
        @csrf
        @method('PATCH')
        <label for="name">Name</label>
        <input type="text" name="name" value="{{old('name', $user->name)}}" id="name">
        <label for="email">Email</label>
        <input type="email" name="email" value="{{old('email', $user->email)}}" id="email">
        <input type="submit" value="submit">
    </form>
</x-layouts.app>
