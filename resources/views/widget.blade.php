<!DOCTYPE html>
<html>
<head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    .widget { max-width:480px; padding:16px; border:1px solid #ddd; border-radius:8px; font-family:Arial; }
    .widget input, .widget textarea { width:100%; padding:8px; margin:6px 0; }
    .widget .success { color: green; }
    .widget .error { color: red; }
  </style>
</head>
<body>

  <div class="widget" id="feedback-widget">
    <h3>Обратная связь</h3>
    <div id="messages"></div>
    <form id="widget-form">
      <input type="text" name="name" placeholder="Ваше имя" required />
      <input type="text" name="phone" placeholder="+7 (777) 123-45-67" />
      <input type="email" name="email" placeholder="Email" />
      <input type="text" name="subject" placeholder="Тема" required />
      <textarea name="body" placeholder="Сообщение" required></textarea>
      <input type="file" name="files[]" multiple />
      <button type="submit">Отправить</button>
    </form>
  </div>

  <script>
    document.getElementById('widget-form').addEventListener('submit', async function(e){
      e.preventDefault();
      const form = e.target;
      const data = new FormData(form);
      const messages = document.getElementById('messages');
      messages.innerHTML = '';
      try {
        const res = await fetch('/api/tickets', {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
          body: data
        });
        const json = await res.json();
        if (!res.ok) {
          const errs = json.errors || json;
          let html = '<div class="error"><ul>';
          for (const k in errs) {
            html += `<li>${errs[k]}</li>`;
          }
          html += '</ul></div>';
          messages.innerHTML = html;
          return;
        }
        messages.innerHTML = '<div class="success">Заявка отправлена. Спасибо!</div>';
        form.reset();
      } catch (err) {
        messages.innerHTML = '<div class="error">Ошибка соединения. Попробуйте позже.</div>';
      }
    });
  </script>
</body>
</html>