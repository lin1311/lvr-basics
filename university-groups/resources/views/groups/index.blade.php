@extends('layouts.app')

@section('content')
    <h1>Список учебных групп</h1>
    
    <a href="{{ route('groups.create') }}" class="btn btn-success mb-3">Создать новую группу</a>

    @if($groups->count() > 0)
        <div class="list-group">
            @foreach($groups as $group)
                <div class="list-group-item">
                    <h5>{{ $group->title }}</h5>
                    <p>Дата начала: {{ $group->start_from->format('d.m.Y') }}</p>
                    <p>Статус: {{ $group->is_active ? 'Активна' : 'Неактивна' }}</p>
                    <a href="{{ route('groups.show', $group) }}" class="btn btn-primary btn-sm">Просмотреть</a>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">Группы не найдены</div>
    @endif
@endsection