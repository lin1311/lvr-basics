@extends('layouts.app')

@section('content')
    <h1>Группа: {{ $group->title }}</h1>
    
    <div class="card mb-4">
        <div class="card-body">
            <h5>Информация о группе</h5>
            <p><strong>Дата начала:</strong> {{ $group->start_from->format('d.m.Y') }}</p>
            <p><strong>Статус:</strong> {{ $group->is_active ? 'Активна' : 'Неактивна' }}</p>
            <p><strong>Создана:</strong> {{ $group->created_at->format('d.m.Y H:i') }}</p>
        </div>
    </div>

    <h3>Студенты группы</h3>
    
    <a href="{{ route('groups.students.create', $group) }}" class="btn btn-success mb-3">Добавить студента</a>

    @if($students->count() > 0)
        <div class="list-group">
            @foreach($students as $student)
                <div class="list-group-item">
                    <h5>{{ $student->surname }} {{ $student->name }}</h5>
                    <a href="{{ route('groups.students.show', [$group, $student]) }}" class="btn btn-primary btn-sm">Просмотреть</a>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">В этой группе нет студентов</div>
    @endif

    <div class="mt-3">
        <a href="{{ route('groups.index') }}" class="btn btn-secondary">Назад к списку групп</a>
    </div>
@endsection