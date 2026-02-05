<?php

use App\Models\Todo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate as FacadesGate;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

new #[Title('Tareas por hacer')] class extends Component {
    //public Collection $todos;

    public int $id;

    #[Validate('string|max:255|required')]
    public string $title;

    #[Validate('string|max:255|required')]
    public string $description;
    public bool $esCrear;

    public bool $verForm;

    public function mount()
    {
        Auth::loginUsingId(1);
        $this->resetForm();
    }

    #[Computed()]
    public function todos()
    {
        return Todo::all();
    }

    public function editar($id)
    {
        FacadesGate::authorize('admin');
        /** @var Todo */
        $todo = Todo::find($id);
        // $this->title = $todo->title;
        // $this->description = $todo->description;
        $this->fill($todo->only('id', 'title', 'description'));
        $this->verForm = true;
        $this->esCrear = false;
    }

    public function borrar($id)
    {
        Todo::destroy($id);
    }

    public function resetForm()
    {
        $this->id = 0;
        $this->title = '';
        $this->description = '';
        $this->verForm = false;
        $this->esCrear = false;
        $this->resetValidation();
    }

    public function store()
    {
        $this->validate();

        Todo::create(
            $this->only('title', 'description')
        );
        $this->resetForm();
    }

    public function storeOrUpdate()
    {
        if ($this->esCrear) {
            $this->store();
        } else {
            $this->update($this->id);
        }
    }

    public function crear()
    {
        $this->resetForm();
        $this->verForm = true;
        $this->esCrear = true;
    }

    public function update($id)
    {
        FacadesGate::authorize('admin');

        $this->validate();

        /** @var Todo */
        $todo = Todo::find($id);
        $todo->title = $this->title;
        $todo->update($this->only('title', 'description'));
        $this->resetForm();
    }
};
?>
<div class="min-h-screen flex justify-center items-start p-4">

    <div class="flex flex-col gap-8 w-full max-w-6xl">

        <!-- Lista de tareas -->
        <ul class="list bg-violet-100 rounded-box shadow-md flex-1 p-4">

            <h1 class="p-4 pb-2 text-xl font-bold tracking-wide text-center">
                Lista de tareas pendientes
            </h1>

            @foreach ($this->todos as $todo)
            <li
                class="flex flex-col md:flex-row items-start md:items-center justify-between p-4 mb-2 bg-violet-100 rounded-lg">

                <div class="flex-1">
                    <div class="text-md uppercase font-semibold">
                        {{ $todo->title }}
                    </div>
                    <p class="text-sm mt-1 text-gray-700">
                        {{ $todo->description }}
                    </p>
                </div>

                <div class="flex gap-2 mt-2 md:mt-0">
                    @can('admin')
                    <button class="px-10 btn btn-square btn-ghost bg-violet-200"
                        wire:click="editar({{ $todo->id }})">
                        Editar
                    </button>
                    @endcan
                    <button class="btn btn-square btn-ghost bg-violet-200 px-10"
                        wire:click="borrar({{ $todo->id }})">
                        Borrar
                    </button>
                </div>

            </li>
            @endforeach

        </ul>

        <button class="btn btn-primary self-start" wire:click="crear()">Crear nueva tarea</button>

        <!-- Formulario -->
        <fieldset
            class="fieldset bg-violet-100 border-base-300 rounded-box w-96 border p-6 flex-shrink-0
            @if ($verForm) visible
            @else
                hidden md:visible @endif
        ">
            <legend class="fieldset-legend">{{$esCrear ? 'Crear' : 'Editar'}} tarea</legend>

            <label class="label">Título</label>
            <input type="text" class="input w-full @error('title') input-error @enderror" placeholder="Título" wire:model.live.blur="title" />
            @error('title')
            <span class="text-error">{{$message}}</span>
            @enderror
            <label class="label mt-2">Descripción</label>
            <textarea class="textarea w-full @error('description') textarea-error @enderror" placeholder="Descripción" wire:model.blur="description"></textarea>
            @error('description')
                <span class="text-error">{{$message}}</span>
            @enderror

            <button class="btn btn-neutral mt-4 w-full" wire:click="storeOrUpdate()">{{$esCrear? 'Crear': 'Editar'}}</button>
            <button class="btn btn-error" wire:click="resetForm()">Cancelar</button>
        </fieldset>

    </div>

</div>
