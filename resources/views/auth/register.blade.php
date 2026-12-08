<div>
      <div>
        @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{$error}}</li>
                @endforeach
            </ul>
        @endif
     </div>
    <form action="/register" method="post">
        @csrf
        <label for="name">Name</label>
        <input type="text" name="name" value="{{old('name')}}" id="name">
        <label for="email">Email</label>
        <input  type="text" name="email" value="{{old('email')}}" id="email">
        <label for="password">Password</label>
        <input type="password" name="password" id="password">
        <label for="password_confirmation">Password Confirmation</label>
        <input type="password" name="password_confirmation" id="password_confirmation">
        <input type="submit" value="submit">
    </form>
   
</div>
