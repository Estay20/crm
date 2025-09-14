<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Мини CRM') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        #feedback-widget {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 16px;
            width: 400px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        #feedback-widget .success { color: green; margin-bottom:10px; }
        #feedback-widget .error { color: red; margin-bottom:10px; }
        #feedback-widget input, #feedback-widget textarea { width: 100%; margin-bottom: 8px; padding: 6px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Мини CRM-система</a>
            <div>
                <a class="nav-link d-inline text-white" href="{{ route('customers.index') }}">Клиенты</a>
                <a class="nav-link d-inline text-white" href="{{ route('tickets.index') }}">Заявки</a>
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <div id="feedback-widget">
        @include('widget')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleBtn = document.getElementById('toggle-widget');
        const widget = document.getElementById('feedback-widget');

        toggleBtn.addEventListener('click', function(e){
            e.preventDefault();
            widget.style.display = widget.style.display === 'none' ? 'block' : 'none';
        });
    </script>
</body>
</html>