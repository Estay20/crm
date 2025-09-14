@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Создать заявку</h1>

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="customer_id">Клиент</label>
            <select name="customer_id" class="form-control" required>
                <option value="">Выберите клиента</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                @endforeach
            </select>
        </div>

        <div class="form-group mt-2">
            <label for="subject">Тема</label>
            <input type="text" name="subject" class="form-control" required>
        </div>

        <div class="form-group mt-2">
            <label for="message">Сообщение</label>
            <textarea name="message" class="form-control" rows="5"></textarea>
        </div>

        <button type="submit" class="btn btn-success mt-3">Создать</button>
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary mt-3">Назад</a>
    </form>
</div>
@endsection