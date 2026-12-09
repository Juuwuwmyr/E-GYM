<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Under Maintenance — {{ $settings['system_name'] ?? 'MGSO-GymSched' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', 'Inter', system-ui, sans-serif;
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #0f2240 0%, #1a3768 65%, #204178 100%);
            padding: 1.5rem; color: #fff;
        }
        .card {
            background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.14);
            border-radius: 1.25rem; padding: 2.5rem 2rem; max-width: 440px; width: 100%;
            text-align: center; backdrop-filter: blur(8px);
            box-shadow: 0 20px 50px rgba(0,0,0,.35);
        }
        .badge {
            display: inline-flex; align-items: center; gap: .4rem;
            background: rgba(198,146,42,.15); color: #FCD34D;
            font-size: .68rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase;
            padding: .35rem .8rem; border-radius: 999px; margin-bottom: 1.25rem;
        }
        .dot { width: 7px; height: 7px; border-radius: 50%; background: #FCD34D; }
        h1 { font-size: 1.4rem; font-weight: 800; margin-bottom: .6rem; }
        p  { font-size: .88rem; color: rgba(255,255,255,.72); line-height: 1.6; }
        .meta { margin-top: 1.5rem; font-size: .8rem; color: rgba(255,255,255,.55); line-height: 1.9; }
        .meta strong { color: rgba(255,255,255,.85); }
        a.btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
            margin-top: 1.5rem; padding: .6rem 1.25rem; border-radius: .7rem;
            background: linear-gradient(135deg, #D4A038 0%, #b48120 100%);
            color: #fff; font-size: .8rem; font-weight: 700; text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge"><span class="dot"></span> Maintenance Mode</div>
        <h1>{{ $settings['facility_name'] ?? 'Gymnasium' }}</h1>
        <p>
            The online portal is temporarily unavailable while we perform scheduled maintenance.
            Please check back shortly or contact the office for urgent concerns.
        </p>
        <div class="meta">
            @if(!empty($settings['office_name']))<div><strong>{{ $settings['office_name'] }}</strong></div>@endif
            @if(!empty($settings['office_phone']))<div>{{ $settings['office_phone'] }}</div>@endif
            @if(!empty($settings['office_email']))<div>{{ $settings['office_email'] }}</div>@endif
            @if(!empty($settings['office_hours']))<div>{{ $settings['office_hours'] }}</div>@endif
        </div>
        <a class="btn" href="{{ route('admin.login') }}">Staff Sign In</a>
    </div>
</body>
</html>
