@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Редактировать заявку</h1>

    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="customer_id">Клиент</label>
            <select name="customer_id" class="form-control" required>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ $ticket->customer_id == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }} ({{ $customer->phone }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mt-2">
            <label for="subject">Тема</label>
            <input type="text" name="subject" class="form-control" value="{{ $ticket->subject }}" required>
        </div>

        <div class="form-group mt-2">
            <label for="message">Сообщение</label>
            <textarea name="message" class="form-control" rows="5">{{ $ticket->message }}</textarea>
        </div>

        <div class="form-group mt-2">
            <label for="status">Статус</label>
            <select name="status" class="form-control">
                <option value="new" {{ $ticket->status == 'new' ? 'selected' : '' }}>Новая</option>
                <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>В работе</option>
                <option value="done" {{ $ticket->status == 'done' ? 'selected' : '' }}>Выполнена</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success mt-3">Сохранить</button>
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary mt-3">Назад</a>
    </form>
</div>
@endsection