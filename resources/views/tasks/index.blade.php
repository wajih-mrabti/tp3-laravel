@extends('layouts.app')

@section('title', 'Mes Tâches')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Mes Tâches <span class="badge bg-primary">{{ $tasks->count() }}</span></h1>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Nouvelle Tâche
    </a>
</div>

@forelse($tasks as $task)
    <div class="card mb-2 {{ $task->completed ? 'border-success' : '' }}">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <h5 class="{{ $task->completed ? 'text-decoration-line-through text-muted' : '' }}">
                        {{ $task->title }}
                    </h5>
                    @if($task->description)
                        <p class="text-muted mb-2">{{ $task->description }}</p>
                    @endif
                    @if($task->completed)
                        <span class="badge bg-success">Terminée</span>
                    @else
                        <span class="badge bg-warning">En cours</span>
                    @endif
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">
                        Modifier
                    </a>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette tâche ?')">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="text-center py-5">
        <h3 class="text-muted">Aucune tâche</h3>
        <p class="text-muted">
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">Créer votre première tâche</a>
        </p>
    </div>
@endforelse
@endsection
