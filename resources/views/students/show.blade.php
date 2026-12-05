@extends('layout')

@section('title', $student->surname . ' ' . $student->name)

@section('content')

    <a href="{{ route('groups.show', $group) }}" class="back">
        ← Назад к группе
    </a>

    <h1>{{ $student->surname }} {{ $student->name }}</h1>

    <div class="card">

        <h2>Информация о студенте</h2>

        <p><strong>ID:</strong> {{ $student->id }}</p>

        <p><strong>Фамилия:</strong> {{ $student->surname }}</p>

        <p><strong>Имя:</strong> {{ $student->name }}</p>

        <p><strong>ID группы:</strong> {{ $student->group_id }}</p>

        <p>
            <strong>Учебная группа:</strong>

            <a href="{{ route('groups.show', $group) }}">
                {{ $group->title }}
            </a>
        </p>

        <p>
            <strong>Дата создания:</strong>
            {{ $student->created_at->format('d.m.Y H:i:s') }}
        </p>

        <p>
            <strong>Дата обновления:</strong>
            {{ $student->updated_at->format('d.m.Y H:i:s') }}
        </p>

    </div>

@endsection