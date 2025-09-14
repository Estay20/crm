@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Заявки</h1>
    <a href="{{ route('tickets.create') }}" class="btn btn-primary">Добавить заявку</a>
    <table class="table mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Клиент</th>
                <th>Тема</th>
                <th>Сообщение</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->id }}</td>
                    <td>{{ $ticket->customer->name }}</td>
                    <td>{{ $ticket->subject }}</td>
                    <td>{{ Str::limit($ticket->message, 50) }}</td>
                    <td>{{ $ticket->status }}</td>
                    <td>
                        <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-info btn-sm">Просмотр</a>
                        <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-warning btn-sm">Редактировать</a>
                        <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Удалить заявку?')">Удалить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection