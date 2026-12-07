@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    Личный кабинет
                </div>

                <div class="card-body">
                    <div class="alert alert-success">
                        Вы успешно авторизованы!
                    </div>

                    <h4>Информация о пользователе</h4>

                    <table class="table">
                        <tbody>
                            <tr>
                                <th>ID</th>
                                <td>{{ $user->id }}</td>
                            </tr>
                            <tr>
                                <th>Имя</th>
                                <td>{{ $user->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $user->email }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <a href="{{ route('groups.index') }}"
                       class="btn btn-primary">
                        Перейти к учебным группам
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection