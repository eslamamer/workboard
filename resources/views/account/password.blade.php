<x-layouts.app title="Change Password">
    <x-form-errors/>
    <form action="{{route('account.password.update')}}" method="post" novalidate>
        @csrf
        @method('PUT')
        <label for="current_password">Current Password</label>
        <input type="password" name="current_password" id="current_password"/>
        <label for="password">New Password</label>
        <input type="password" name="password" id="password"/>
        <label for="password_confirmation">Confirm Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation"/>
        <input type="submit" value="submit"/>
    </form>
</x-layouts.app>


