<?php

use App\Enums\PersonType;
use App\Models\Person\Person;
use App\Models\User;

test('página de listagem de pessoas exibe o botão de novo cadastro', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('people.index'))
        ->assertOk()
        ->assertSee(route('people.create'));
});

test('lista apenas as pessoas do usuário autenticado', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $ownPerson = Person::factory()->create([
        'user_id' => $user->id,
        'name' => 'Maria Oliveira',
        'type' => PersonType::Física,
    ]);

    $otherPerson = Person::factory()->create([
        'user_id' => $otherUser->id,
        'name' => 'Empresa Terceira',
        'type' => PersonType::Jurídica,
    ]);

    $this->actingAs($user);

    $this->get(route('people.index'))
        ->assertOk()
        ->assertSee($ownPerson->name)
        ->assertSee('Pessoa Física')
        ->assertSee(route('people.edit', $ownPerson))
        ->assertDontSee($otherPerson->name);
});
