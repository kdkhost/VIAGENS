<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Manutencao - {{ config('app.name') }}</title>
    <style>
        :root { color-scheme: light dark; font-family: Arial, sans-serif; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; background: #0f172a; color: #f8fafc; }
        main { width: min(92vw, 720px); padding: 40px; border: 1px solid rgba(255,255,255,.14); border-radius: 14px; background: rgba(15,23,42,.82); box-shadow: 0 24px 80px rgba(0,0,0,.32); }
        .badge { display: inline-block; padding: 8px 12px; border-radius: 8px; background: #d4af37; color: #111827; font-weight: 700; }
        h1 { margin: 22px 0 12px; font-size: clamp(32px, 6vw, 56px); line-height: 1; }
        p { color: #cbd5e1; line-height: 1.7; }
        .timer { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 24px; }
        .timer div { padding: 16px 10px; border-radius: 10px; background: rgba(255,255,255,.08); text-align: center; }
        .timer strong { display: block; font-size: 28px; color: #fff; }
        code { color: #fde68a; word-break: break-all; }
        @media (max-width: 560px) { main { padding: 26px; } .timer { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body>
<main>
    <span class="badge">Manutencao programada</span>
    <h1>Voltamos em breve</h1>
    <p>{{ $message }}</p>
    <div class="timer" data-release="{{ $releaseAt }}">
        <div><strong data-days>00</strong><span>dias</span></div>
        <div><strong data-hours>00</strong><span>horas</span></div>
        <div><strong data-minutes>00</strong><span>min</span></div>
        <div><strong data-seconds>00</strong><span>seg</span></div>
    </div>
    <p>Para liberar este dispositivo no painel administrativo, use o codigo: <code>{{ $device }}</code></p>
</main>
<script>
    const timer = document.querySelector('[data-release]');
    const target = timer?.dataset.release ? new Date(timer.dataset.release.replace(' ', 'T')).getTime() : 0;
    const pad = (value) => String(value).padStart(2, '0');
    const tick = () => {
        if (!target) return;
        const diff = Math.max(0, target - Date.now());
        const days = Math.floor(diff / 86400000);
        const hours = Math.floor(diff / 3600000) % 24;
        const minutes = Math.floor(diff / 60000) % 60;
        const seconds = Math.floor(diff / 1000) % 60;
        document.querySelector('[data-days]').textContent = pad(days);
        document.querySelector('[data-hours]').textContent = pad(hours);
        document.querySelector('[data-minutes]').textContent = pad(minutes);
        document.querySelector('[data-seconds]').textContent = pad(seconds);
        if (diff === 0) window.location.reload();
    };
    tick();
    window.setInterval(tick, 1000);
</script>
</body>
</html>
