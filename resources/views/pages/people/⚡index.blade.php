<?php

use App\Models\Person;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Pessoas')] class extends Component {
    use WithPagination;

    /**
     * @return LengthAwarePaginator<int, Person>
     */
    #[Computed]
    public function people(): LengthAwarePaginator
    {
        /** @var User $user */
        $user = Auth::user();

        return $user->people()
            ->latest()
            ->paginate(10);
    }
}; ?>

<section class="w-full space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <flux:heading size="lg">{{ __('Pessoas') }}</flux:heading>
            <flux:text class="mt-1">{{ __('Gerencie as pessoas cadastradas.') }}</flux:text>
        </div>

        <flux:button
            variant="primary"
            icon="plus"
            :href="route('people.create')"
            wire:navigate
        >
            {{ __('Nova pessoa') }}
        </flux:button>
    </div>

    @if ($this->people->isEmpty())
        <flux:card>
            <flux:text>{{ __('Nenhuma pessoa cadastrada até o momento.') }}</flux:text>
        </flux:card>
    @else
        <flux:table :paginate="$this->people">
            <flux:table.columns>
                <flux:table.column>{{ __('Nome') }}</flux:table.column>
                <flux:table.column>{{ __('Tipo') }}</flux:table.column>
                <flux:table.column>{{ __('Cadastro') }}</flux:table.column>
                <flux:table.column align="end">{{ __('Ações') }}</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @foreach ($this->people as $person)
                    <flux:table.row :key="$person->id">
                        <flux:table.cell variant="strong">
                            {{ $person->name }}
                        </flux:table.cell>

                        <flux:table.cell>
                            <flux:badge size="sm">
                                {{ $person->type->label() }}
                            </flux:badge>
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $person->created_at?->format('d/m/Y') }}
                        </flux:table.cell>

                        <flux:table.cell align="end">
                            <flux:button
                                size="sm"
                                variant="ghost"
                                icon="pencil-square"
                                :href="route('people.edit', $person)"
                                wire:navigate
                            >
                                {{ __('Editar') }}
                            </flux:button>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif
</section>
