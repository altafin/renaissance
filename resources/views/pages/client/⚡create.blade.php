<?php

use App\Enums\PersonType;
use App\Models\Person\Person;
use App\Models\User;
use App\Models\Client;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Novo Cliente')]
class extends Component {
    public string $name = '';

    public int|string $type = '';

    public function save(): void
    {
        $validated = $this->validate(Person::validationRules());

        /** @var User $user */
        $user = Auth::user();

        $user->people(Client::class)->create([
            'name' => $validated['name'],
            'type' => (int)$validated['type'],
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

            <flux:button variant="ghost" :href="route('client.index')" wire:navigate>
                {{ __('Voltar') }}
            </flux:button>
        </div>
    </form>
</section>
