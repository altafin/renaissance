<?php

use App\Enums\PersonType;
use App\Models\Person\Person;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Editar pessoa')]
class extends Component {
    public Person $person;

    public string $name = '';

    public int|string $type = '';

    public function mount(Person $person): void
    {
        abort_unless($person->user_id === Auth::id(), 403);

        $this->person = $person;
        $this->name = $person->name;
        $this->type = $person->type->value;
    }

    public function save(): void
    {
        abort_unless($this->person->user_id === Auth::id(), 403);

        $validated = $this->validate(Person::validationRules());

        $this->person->update([
            'name' => $validated['name'],
            'type' => (int)$validated['type'],
        ]);

        Flux::toast(variant: 'success', text: __('Pessoa atualizada com sucesso.'));
    }
}; ?>

<section class="w-full max-w-xl space-y-6">
    <div>
        <flux:heading size="lg">{{ __('Editar pessoa') }}</flux:heading>
        <flux:text class="mt-1">{{ __('Atualize os dados da pessoa selecionada.') }}</flux:text>
    </div>

    <form wire:submit="save" class="space-y-6">
        <flux:input
            wire:model="name"
            :label="__('Nome')"
            type="text"
            required
            autofocus
            autocomplete="name"
        />

        <flux:select
            wire:model="type"
            :label="__('Tipo')"
            :placeholder="__('Selecione o tipo')"
            required
        >
            @foreach (PersonType::cases() as $personType)
                <flux:select.option value="{{ $personType->value }}">
                    {{ $personType->label() }}
                </flux:select.option>
            @endforeach
        </flux:select>

        <div class="flex items-center gap-4">
            <flux:button variant="primary" type="submit">
                {{ __('Salvar') }}
            </flux:button>

            <flux:button variant="ghost" :href="route('people.index')" wire:navigate>
                {{ __('Voltar') }}
            </flux:button>
        </div>
    </form>
</section>
