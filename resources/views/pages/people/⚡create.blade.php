<?php

use App\Enums\PersonType;
use App\Models\User;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Novo Cliente')] class extends Component {
    public string $name = '';

    public int|string $type = '';

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'integer', Rule::in(array_column(PersonType::cases(), 'value'))],
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->people()->create([
            'name' => $validated['name'],
            'type' => (int) $validated['type'],
        ]);

        $this->reset(['name', 'type']);

        Flux::toast(variant: 'success', text: __('Cliente cadastrado com sucesso.'));
    }
}; ?>

<section class="w-full max-w-xl space-y-6">
    <div>
        <flux:heading size="lg">{{ __('Cadastrar cliente') }}</flux:heading>
        <flux:text class="mt-1">{{ __('Informe o nome do cliente para realizar o cadastro.') }}</flux:text>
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
