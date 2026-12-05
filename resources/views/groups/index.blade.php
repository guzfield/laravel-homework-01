@extends('layout')

@section('title', 'Список групп')

@section('content')

    <h1>Список учебных групп</h1>

    <div class="card">
        <a href="{{ route('groups.create') }}" class="btn">
            + Создать группу
        </a>
    </div>

    <div class="card">

        @if ($groups->isEmpty())

            <p class="muted">
                Пока нет ни одной учебной группы.
                Создайте первую группу.
            </p>

        @else

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название группы</th>
                            <th>Начало обучения</th>
                            <th>Статус</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($groups as $group)
                            <tr>
                                <td>{{ $group->id }}</td>

                                <td>
                                    <a href="{{ route('groups.show', $group) }}">
                                        {{ $group->title }}
                                    </a>
                                </td>

                                <td>
                                    {{ $group->start_from->format('d.m.Y') }}
                                </td>

                                <td>
                                    @if ($group->is_active)
                                        <span class="status active">
                                            Активна
                                        </span>
                                    @else
                                        <span class="status inactive">
                                            Ожидает начала
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif

    </div>

@endsection