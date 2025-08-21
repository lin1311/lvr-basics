@extends('layouts.app')

@section('content')
    <h1>Информация о студенте</h1>
    
    <div class="card">
        <div class="card-body">
            <h5>{{ $student->surname }} {{ $student->name }}</h5>
            <p><strong>Группа:</strong> {{ $group->title }}</p>
            <p><strong>Дата начала обучения группы:</strong> {{ $group->start_from->format('d.m.Y') }}</p>
            <p><strong>Статус группы:</strong> {{ $group->is_active ? 'Активна' : 'Неактивна' }}</p>
            <p><strong>Дата добавления студента:</strong> {{ $student->created_at->format('d.m.Y H:i') }}</p>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('groups.show', $group) }}" class="btn btn-secondary">Назад к группе</a>
        <a href="{{ route('groups.index') }}" class="btn btn-primary">Назад к списку групп</a>
    </div>
@endsection