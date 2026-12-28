<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('Reject register with existing email',
    function () {
        User::factory()->
        create(['name' => 'user7',
            'email' => 'user7@user.com',
            'password' => 'Password123']);

        $response = $this->post(route('register.store'),
            ['name' => 'user7', 'email' => 'user7@user.com',
                'password' => 'Password123', 'password_confirmation' => 'Password123']);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseHas('users', ['email' => 'user7@user.com']);
        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    });

test('correct registration and login redirction',
    function () {
        $response = $this->post(route('register.store'),
            ['name' => 'user8', 'email' => 'user8@user.com',
                'password' => 'Password123', 'password_confirmation' => 'Password123']);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Account created. Please log in.');
        $this->assertDatabaseHas('users', ['email' => 'user8@user.com']);
        $record = User::firstWhere('email', 'user8@user.com');
        expect($record->password)->not()->toBe('Password123');
        expect(Hash::check('Password123', $record->password))->toBeTrue();
        $this->assertGuest();

    });
