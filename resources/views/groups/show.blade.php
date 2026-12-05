@extends('layout')

@section('title', $group->title)

@section('content')

    <a href="{{ route('groups.index') }}" class="back">
        ← Назад к списку групп
    </a>

    <h1>{{ $group->title }}</h1>

    <div class="card">

        <h2>Информация о группе</h2>

        <p><strong>ID:</strong> {{ $group->id }}</p>

        <p><strong>Название:</strong> {{ $group->title }}</p>

        <p>
            <strong>Дата начала обучения:</strong>
            {{ $group->start_from->format('d.m.Y') }}
        </p>

        <p>
            <strong>Статус:</strong>

            @if ($group->is_active)
                <span class="status active">Активна</span>
            @else
                <span class="status inactive">Ожидает начала</span>
            @endif
        </p>

        <p>
            <strong>Дата создания:</strong>
            {{ $group->created_at->format('d.m.Y H:i:s') }}
        </p>

        <p>
            <strong>Дата обновления:</strong>
            {{ $group->updated_at->format('d.m.Y H:i:s') }}
        </p>

    </div>

    <div class="card">

        <h2>Студенты группы ({{ $group->students->count() }})</h2>

        <a href="{{ route('groups.students.create', $group) }}" class="btn">
            + Добавить студента
        </a>

        @if ($group->students->isEmpty())

            <p class="muted">
                В этой группе пока нет студентов.
            </p>

        @else

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Фамилия</th>
                            <th>Имя</th>
                            <th>Действие</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($group->students as $student)
                            <tr>
                                <td>{{ $student->id }}</td>
                                <td>{{ $student->surname }}</td>
                                <td>{{ $student->name }}</td>
                                <td>
                                    <a href="{{ route('groups.students.show', [$group, $student]) }}">
                                        Подробнее →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif

    </div>

@endsection