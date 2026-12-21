<?php
use App\Models\User;
test('registration is rejected when the email is already taken', function () {
    User::factory()->create(['name'=>'user5', 'email'=>'user@user.com', 'password'=>'22']);
    $response = $this->post(route('register.store'), ['name'=>'user5', 'email'=>'user@user.com', 'password'=>'22', 'password_confirmation'=>'22']);

    $response->assertSessionHasErrors('email');
    $this->assertDatabaseCount('users', 1);
    $this->assertGuest();
});
