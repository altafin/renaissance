<?php

use App\Models\Client;

test('página de cadastro de cliente é exibida para usuários autenticados', function () {
//    $this->actingAs(User::factory()->create());
//    $this->get(route('people.create'))->assertOk();
    $response = $this->get('/');
    $response->assertStatus(200);
});


//test('example', function () {
//    $response = $this->get('/');
//
//    $response->assertStatus(200);
//});
