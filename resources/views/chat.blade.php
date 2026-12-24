<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AI Assistant</title>
  <style>
    * { box-sizing: border-box; }
    body { margin:0; min-height:100vh; display:grid; place-items:center; background:linear-gradient(135deg,#123c69,#1f8a8a); font-family:system-ui,sans-serif; }
    .chat { width:min(420px,100vw); height:min(650px,100vh); display:flex; flex-direction:column; background:#f4f8fb; color:#162033; border-radius:20px; overflow:hidden; box-shadow:0 20px 50px #0006; }
    h2 { margin:0; padding:18px; background:#123c69; color:#fff; font-size:18px; }
    #log { flex:1; overflow-y:auto; padding:14px; display:flex; flex-direction:column; }
    #log p { max-width:80%; margin:5px 0; padding:10px 14px; border-radius:16px; white-space:pre-wrap; overflow-wrap:anywhere; }
    .bot { align-self:flex-start; background:#fff; }
    .user { align-self:flex-end; background:#1f7a7a; color:#fff; }
    form { display:flex; gap:8px; padding:12px; background:#fff; }
    input { flex:1; min-width:0; padding:12px 16px; border:1px solid #cbd8e3; border-radius:24px; }
    button { border:0; border-radius:24px; padding:0 20px; background:#ffd166; font-weight:600; cursor:pointer; }
  </style>
</head>
<body>
  <div class="chat">
    <h2>🤖 AI Assistant</h2>
    <div id="log"><p class="bot">Hi! How can I help you?</p></div>
    <form id="f">
      <input id="msg" required maxlength="1000" autocomplete="off" placeholder="Type a message">
      <button>Send</button>
    </form>
  </div>

  <script>
    const log = document.getElementById('log');

    const add = (type, text) => {
      const p = document.createElement('p');
      p.className = type;
      p.textContent = text;
      log.appendChild(p);
      log.scrollTop = log.scrollHeight;
      return p;
    };

    document.getElementById('f').onsubmit = async e => {
      e.preventDefault();
      const input = document.getElementById('msg');
      const message = input.value;
      add('user', message);
      input.value = '';
      const bubble = add('bot', 'Typing...');

      try {
        const res = await fetch('/chat', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({ message })
        });
        const data = await res.json();
        bubble.textContent = data.reply || data.message;
      } catch {
        bubble.textContent = 'Something went wrong. Try again.';
      }
      log.scrollTop = log.scrollHeight;
    };
    @js($messages).forEach(m => add(m.role, m.content));
  </script>
</body>
</html>