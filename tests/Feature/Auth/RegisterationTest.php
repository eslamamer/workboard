<?php
use App\Models\User;
test('Reject register with existing email',
 function ()
  {
    User::factory()->
    create(['name'=>'user7',
     'email'=>'user7@user.com',
     'password'=>'22']);
    
    $response = $this->post(route('register.store'),
     ['name'=>'user7', 'email'=>'user7@user.com',
    'password'=>'22', 'password_confirmation'=>'22']);

    $response->assertSessionHasErrors('email');
    $this->assertDatabaseHas('users',['email'=>'user7@user.com']);
    $this->assertDatabaseCount('users', 1);
    $this->assertGuest();
});
