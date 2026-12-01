<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests are redirected to the admin login', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

test('the admin login page renders', function () {
    $this->get('/admin/login')
        ->assertSuccessful()
        ->assertSee('Jacqueline Wanjiku Waihenya');
});

test('admins can open the dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get('/admin')
        ->assertSuccessful();
});
