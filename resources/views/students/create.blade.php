@extends('layout')

@section('title', 'Добавление студента')

@section('content')

    <a href="{{ route('groups.show', $group) }}" class="back">
        ← Назад к группе
    </a>

    <h1>Добавление студента</h1>

    <div class="card">

        <p>
            <strong>Учебная группа:</strong>
            {{ $group->title }}
        </p>

        <form action="{{ route('groups.students.store', $group) }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="surname">Фамилия студента</label>

                <input
                    type="text"
                    id="surname"
                    name="surname"
                    value="{{ old('surname') }}"
                    placeholder="Например, Петров"
                    required
                >
            </div>

            <div class="form-group">
                <label for="name">Имя студента</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Например, Иван"
                    required
                >
            </div>

            <button type="submit" class="btn">
                Добавить студента
            </button>

        </form>

    </div>

@endsection