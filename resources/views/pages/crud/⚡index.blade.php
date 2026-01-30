<?php

use App\Models\Todo;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

new class extends Component
{
    public Collection $todos;

    public bool $verformulario = false;
    public int $id;
    public string $title = '';
    public string $description = '';

    public function mount()
    {
        $this->todos = Todo::all();
    }

    public function editar($id)
    {
        $todo = Todo::find($id);
        $this->fill($todo->only('id','title', 'description'));
        $this->verformulario = true;
    }

    public function borrar($id)
    {
        Todo::destroy($id);
    }

    public function resetForm()
    {
        $this->title = '';
        $this->description = '';
        $this->verformulario = false;
    }

    public function update($id)
    {
        $todo = Todo::find($id);
        $todo->title = $this->title;
        $todo->description = $this->description;
        $todo->save();
        $this->resetForm();
    }
};
?>
<div class="min-h-screen flex justify-center items-start p-4">

    <div class="flex gap-8 w-full max-w-6xl">

        <!-- Lista de tareas -->
        <ul class="list bg-violet-100 rounded-box shadow-md flex-1 p-4">

            <h1 class="p-4 pb-2 text-xl font-bold tracking-wide text-center">
                Lista de tareas pendientes
            </h1>

            @foreach ($todos as $todo)
                <li class="flex flex-col md:flex-row items-start md:items-center justify-between p-4 mb-2 bg-violet-100 rounded-lg">

                    <div class="flex-1">
                        <div class="text-md uppercase font-semibold">
                            {{ $todo->title }}
                        </div>
                        <p class="text-sm mt-1 text-gray-700">
                            {{ $todo->description }}
                        </p>
                    </div>

                    <div class="flex gap-2 mt-2 md:mt-0">
                        <button class="px-10 btn btn-square btn-ghost bg-violet-200" wire:click="editar({{ $todo->id }})">
                            Editar
                        </button>
                        <button class="btn btn-square btn-ghost bg-violet-200 px-10" wire:click="borrar({{ $todo->id }})">
                            Borrar
                        </button>
                    </div>

                </li>
            @endforeach

        </ul>

        <!-- Formulario -->
        <fieldset class="fieldset bg-violet-100 border-base-300 rounded-box w-96 border p-6 flex-shrink-0
            @if ($verformulario)
                visible
            @else
                hidden md:visible
            @endif
        ">
            <legend class="fieldset-legend">Añadir nueva tarea</legend>

            <label class="label">Título</label>
            <input type="text" class="input w-full" placeholder="Título" wire:model="title"/>

            <label class="label mt-2">Descripción</label>
            <textarea class="textarea w-full" placeholder="Descripción" wire:model="description"></textarea>

            <button class="btn btn-neutral mt-4 w-full"
            wire:click="update({{$id}})">Editar</button>
            <button class="btn btn-error" wire:click="resetForm()">Cancelar</button>
        </fieldset>

    </div>

</div>
