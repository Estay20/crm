@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Главная страница</h1>
    <p>Ниже встроен виджет обратной связи:</p>

    <iframe src="{{ url('/widget') }}" width="2000" height="2000"></iframe>
</div>
@endsection