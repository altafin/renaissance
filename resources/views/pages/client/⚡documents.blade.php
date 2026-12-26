<?php

use App\Models\Person\Person;
use Livewire\Component;

new #[Title('Documentos do cliente')]
class extends Component {
    public Person $person;
    public string $name = '';
    public int|string $type = '';

    public function mount(Person $person): void
    {
        abort_unless($person->user_id === Auth::id(), 403);

        $this->person = $person;
        $this->name = $person->name;
        $this->type = $person->type->label();
    }

};
?>
<section class="w-full">
    @include('pages.client.partials.client-heading')
    {{--<section class="w-full max-w-xl space-y-6">--}}
    <x-pages::client.layout :heading="__('Documentos')" :subheading="__('Documentos necessários do cliente')">
        <div class="grid grid-cols-2 gap-4">
            <flux:field>
                <flux:label>Nome</flux:label>
                <div class="text-sm text-zinc-500 dark:text-white/70">
                    {{ $this->name }}
                </div>
            </flux:field>
            <flux:field>
                <flux:label>Tipo</flux:label>
                <div class="text-sm text-zinc-500 dark:text-white/70">
                    {{ $this->type }}
                </div>
            </flux:field>
        </div>
    </x-pages::client.layout>
</section>
