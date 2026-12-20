<?php

use App\Enums\PersonType;
use App\Models\Person\Person;
use App\Models\User;
use Livewire\Livewire;

test('página de cadastro de cliente é exibida para usuários autenticados', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('people.create'))->assertOk();
});

test('é possível cadastrar um cliente apenas com o nome', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::people.create')
        ->set('name', 'Empresa Exemplo Ltda')
        ->set('type', PersonType::Física->value)
        ->call('save')
        ->assertHasNoErrors();

    expect(Person::where('name', 'Empresa Exemplo Ltda')->exists())->toBeTrue();
});

test('o nome do cliente é obrigatório', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test('pages::people.create')
        ->set('name', '')
        ->call('save')
        ->assertHasErrors(['name' => 'required']);
});
