<?php

use App\Enums\PersonType;
use App\Models\Person\Person;
use App\Models\User;
use Livewire\Livewire;

test('página de edição de pessoa é exibida para o usuário proprietário', function () {
    $user = User::factory()->create();
    $person = Person::factory()->create([
        'user_id' => $user->id,
        'name' => 'João da Silva',
        'type' => PersonType::Física,
    ]);

    $this->actingAs($user);

    $this->get(route('people.edit', $person))
        ->assertOk()
        ->assertSee('Editar pessoa')
        ->assertSeeLivewire('pages::people.edit');
});

test('usuário não pode acessar a edição de pessoa de outro usuário', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $otherPerson = Person::factory()->create(['user_id' => $otherUser->id]);

    $this->actingAs($user);

    $this->get(route('people.edit', $otherPerson))
        ->assertForbidden();
});

test('é possível atualizar os dados da pessoa', function () {
    $user = User::factory()->create();
    $person = Person::factory()->create([
        'user_id' => $user->id,
        'name' => 'Nome Antigo',
        'type' => PersonType::Física,
    ]);

    $this->actingAs($user);

    Livewire::test('pages::people.edit', ['person' => $person])
        ->assertSet('name', 'Nome Antigo')
        ->assertSet('type', PersonType::Física->value)
        ->set('name', 'Empresa Atualizada Ltda')
        ->set('type', PersonType::Jurídica->value)
        ->call('save')
        ->assertHasNoErrors();

    expect($person->fresh())
        ->name->toBe('Empresa Atualizada Ltda')
        ->type->toBe(PersonType::Jurídica);
});

test('usuário não pode montar componente de edição para pessoa de outro usuário', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $otherPerson = Person::factory()->create(['user_id' => $otherUser->id]);

    $this->actingAs($user);

    Livewire::test('pages::people.edit', ['person' => $otherPerson])
        ->assertForbidden();
});

test('o nome e o tipo são obrigatórios na edição', function () {
    $user = User::factory()->create();
    $person = Person::factory()->create([
        'user_id' => $user->id,
        'name' => 'Pessoa Teste',
        'type' => PersonType::Física,
    ]);

    $this->actingAs($user);

    Livewire::test('pages::people.edit', ['person' => $person])
        ->set('name', '')
        ->set('type', '')
        ->call('save')
        ->assertHasErrors(['name' => 'required', 'type' => 'required']);
});
