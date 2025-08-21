@extends('layouts.app')

@section('content')
    <h1>Создание новой группы</h1>
    
    <form action="{{ route('groups.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label for="title" class="form-label">Название группы</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>

        <div class="mb-3">
            <label for="start_from" class="form-label">Дата начала обучения</label>
            <input type="date" class="form-control" id="start_from" name="start_from" required>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" checked>
            <label class="form-check-label" for="is_active">Группа активна</label>
        </div>

        <button type="submit" class="btn btn-primary">Создать группу</button>
        <a href="{{ route('groups.index') }}" class="btn btn-secondary">Назад</a>
    </form>
@endsection