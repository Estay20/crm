@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Просмотр заявки</h1>

    <div class="card">
        <div class="card-body">
            <h5><strong>Клиент:</strong> {{ $ticket->customer->name }} ({{ $ticket->customer->phone }})</h5>
            <p><strong>Тема:</strong> {{ $ticket->subject }}</p>
            <p><strong>Сообщение:</strong> {{ $ticket->message }}</p>
            <p><strong>Статус:</strong> {{ $ticket->status }}</p>
            <p><strong>Дата создания:</strong> {{ $ticket->created_at->format('d.m.Y H:i') }}</p>
        </div>
    </div>

    <a href="{{ route('tickets.index') }}" class="btn btn-secondary mt-3">Назад</a>
</div>
@endsection