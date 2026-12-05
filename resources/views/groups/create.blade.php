@extends('layout')

@section('title', 'Создание группы')

@section('content')

    <a href="{{ route('groups.index') }}" class="back">
        ← Назад к списку групп
    </a>

    <h1>Создание учебной группы</h1>

    <div class="card">

        <form action="{{ route('groups.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="title">Название группы</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Например, Группа FS-01"
                    required
                >
            </div>

            <div class="form-group">
                <label for="start_from">Дата начала обучения</label>

                <input
                    type="date"
                    id="start_from"
                    name="start_from"
                    value="{{ old('start_from') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label>
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(old('is_active'))
                    >
                    Группа начала обучение
                </label>
            </div>

            <button type="submit" class="btn">
                Создать группу
            </button>

        </form>

    </div>

@endsection
