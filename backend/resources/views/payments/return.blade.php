<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Retorno de pagamento - {{ config('app.name') }}</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f8fafc;
            --surface: #ffffff;
            --ink: #17202a;
            --muted: #64748b;
            --brand: #0f766e;
            --gold: #d4af37;
            --border: rgba(15, 23, 42, .12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: var(--bg);
            color: var(--ink);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        main {
            width: min(92vw, 46rem);
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
            box-shadow: 0 18px 48px rgba(15, 23, 42, .12);
            padding: clamp(1.25rem, 4vw, 2rem);
        }

        .brand {
            display: flex;
            gap: .75rem;
            align-items: center;
            font-weight: 900;
        }

        .mark {
            display: grid;
            width: 2.75rem;
            height: 2.75rem;
            place-items: center;
            border-radius: 8px;
            background: var(--gold);
            color: #0f172a;
        }

        h1 {
            margin: 1.25rem 0 .5rem;
            font-size: clamp(1.75rem, 6vw, 2.5rem);
            line-height: 1.08;
        }

        p {
            color: var(--muted);
            line-height: 1.65;
        }

        dl {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .75rem;
            margin: 1.5rem 0;
        }

        div.item {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: .85rem;
        }

        dt {
            color: var(--muted);
            font-size: .78rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        dd {
            margin: .25rem 0 0;
            font-weight: 800;
            word-break: break-word;
        }

        a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 2.75rem;
            border-radius: 8px;
            padding: .75rem 1rem;
            background: var(--brand);
            color: white;
            font-weight: 800;
            text-decoration: none;
        }

        @media (max-width: 640px) {
            dl {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<main>
    <div class="brand">
        <span class="mark">RC</span>
        <span>{{ config('app.name') }}</span>
    </div>
    <h1>Pagamento registrado</h1>
    <p>
        Recebemos o retorno do gateway. A equipe confere a baixa automaticamente por webhook e conciliacao.
    </p>

    <dl>
        <div class="item">
            <dt>Referencia</dt>
            <dd>{{ $transaction->external_reference ?: $transaction->id }}</dd>
        </div>
        <div class="item">
            <dt>Status</dt>
            <dd>{{ $transaction->status }}</dd>
        </div>
        <div class="item">
            <dt>Gateway</dt>
            <dd>{{ $transaction->paymentGateway?->name ?: $transaction->gateway }}</dd>
        </div>
        <div class="item">
            <dt>Valor</dt>
            <dd>R$ {{ number_format((float) $transaction->amount, 2, ',', '.') }}</dd>
        </div>
    </dl>

    <a href="{{ config('app.frontend_url', env('FRONTEND_URL', 'http://127.0.0.1:3013')) }}">Voltar ao site</a>
</main>
</body>
</html>
