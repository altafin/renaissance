<?php

use App\Models\Person\Person;
use App\Models\User;
use Livewire\Livewire;

test('listagem exibe botão de exclusão com confirmação SweetAlert2', function () {
    $user = User::factory()->create();
    Person::factory()->create([
        'user_id' => $user->id,
        'name' => 'Carlos Eduardo',
    ]);

    $this->actingAs($user);

    $this->get(route('people.index'))
        ->assertOk()
        ->assertSee('Excluir')
        ->assertSee('window.confirmAction', false);
});

test('usuário pode remover pessoa usando soft delete', function () {
    $user = User::factory()->create();
    $person = Person::factory()->create([
        'user_id' => $user->id,
        'name' => 'Maria Silva',
    ]);

    $this->actingAs($user);

    Livewire::test('pages::people.index')
        ->call('delete', $person->id)
        ->assertHasNoErrors();

    $this->assertSoftDeleted('people', [
        'id' => $person->id,
    ]);

    expect(Person::withTrashed()->find($person->id)?->deleted_at)->not->toBeNull()
        ->and($user->people()->count())->toBe(0);
});

test('usuário não pode remover pessoa de outro usuário', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $otherPerson = Person::factory()->create([
        'user_id' => $otherUser->id,
    ]);

    $this->actingAs($user);

    Livewire::test('pages::people.index')
        ->call('delete', $otherPerson->id)
        ->assertForbidden();

    expect($otherPerson->fresh()?->deleted_at)->toBeNull();
});
