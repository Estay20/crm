@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Информация о клиенте</h1>

    <ul class="list-group">
        <li class="list-group-item"><strong>ID:</strong> {{ $customer->id }}</li>
        <li class="list-group-item"><strong>Имя:</strong> {{ $customer->name }}</li>
        <li class="list-group-item"><strong>Телефон:</strong> {{ $customer->phone }}</li>
        <li class="list-group-item"><strong>Email:</strong> {{ $customer->email }}</li>
    </ul>

    <a href="{{ route('customers.index') }}" class="btn btn-secondary mt-3">Назад</a>
</div>
@endsection