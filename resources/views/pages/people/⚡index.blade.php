<?php

use App\Models\Person\Person;
use App\Models\User;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Pessoas')]
class extends Component {
    use WithPagination;

    public function delete(int $personId): void
    {
        $person = Person::query()->findOrFail($personId);

        abort_unless($person->user_id === Auth::id(), 403);

        $person->delete();

        unset($this->people);

        if ($this->people->isEmpty()) {
            $this->resetPage();
            unset($this->people);
        }

        Flux::toast(variant: 'success', text: __('Pessoa removida com sucesso.'));
    }

    /**
     * @return LengthAwarePaginator<int, Person>
     */
    #[Computed]
    public function people(): LengthAwarePaginator
    {
        /** @var User $user */
        $user = Auth::user();

        return $user->people()
            ->with('categories')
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
                <flux:table.column>{{ __('Categoria') }}</flux:table.column>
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

                        <flux:table.cell>
                            @foreach($person->categories as $category)
                            <flux:badge size="sm">
                                {{ $category->name }}
                            </flux:badge>
                            @endforeach
                        </flux:table.cell>

                        <flux:table.cell align="end">
                            <div class="flex items-center justify-end gap-2">
                                <flux:button
                                    size="sm"
                                    variant="ghost"
                                    icon="pencil-square"
                                    :href="route('people.edit', $person)"
                                    wire:navigate
                                >
                                    {{ __('Editar') }}
                                </flux:button>

                                <flux:button
                                    size="sm"
                                    variant="ghost"
                                    icon="trash"
                                    class="text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300"
                                    x-on:click="
                                        window.confirmAction({
                                            title: @js(__('Excluir pessoa?')),
                                            text: @js(__('Tem certeza que deseja excluir :name?', ['name' => $person->name])),
                                            confirmButtonText: @js(__('Sim, excluir')),
                                            cancelButtonText: @js(__('Cancelar')),
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                $wire.delete({{ $person->id }});
                                            }
                                        })
                                    "
                                >
                                    {{ __('Excluir') }}
                                </flux:button>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif
</section>
