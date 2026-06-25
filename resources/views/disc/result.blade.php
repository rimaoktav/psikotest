<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Tes DISC - Tipe {{ $result['primary'] }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f5f5f5; }
        #app { padding: 1.5rem 0; max-width: 680px; margin: 0 auto; }
        .result-header { text-align: center; padding: 2rem 0 1.5rem; }
        .primary-badge { display: inline-block; padding: 4px 14px; border-radius: 6px; font-size: 13px; font-weight: 500; margin-bottom: 1rem; }
        .disc-chart { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin: 1.5rem 0; }
        .disc-card { border-radius: 8px; padding: 1rem; text-align: center; border: 1px solid #e0e0e0; background: #fff; }
        .disc-letter { font-size: 28px; font-weight: 500; margin-bottom: 4px; }
        .disc-score { font-size: 22px; font-weight: 500; margin-bottom: 2px; }
        .disc-label { font-size: 11px; color: #666; }
        .bar-wrap { height: 80px; display: flex; align-items: flex-end; justify-content: center; margin-bottom: 8px; }
        .bar { width: 28px; border-radius: 4px 4px 0 0; transition: height 0.8s; }
        .trait-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 1rem 0; }
        .trait-item { background: #f5f5f5; border-radius: 6px; padding: 10px 14px; font-size: 13px; color: #333; }
        .section-title { font-size: 16px; font-weight: 500; color: #333; margin: 1.5rem 0 0.75rem; }
        .desc-box { background: #f5f5f5; border-radius: 8px; padding: 1.25rem; font-size: 14px; line-height: 1.7; color: #333; }
        .btn-restart { display: block; width: 100%; padding: 12px; margin-top: 1.5rem; background: transparent; border: 1px solid #534AB7; border-radius: 6px; color: #534AB7; cursor: pointer; font-size: 14px; font-weight: 500; }
        .btn-restart:hover { background: #EEEDFE; }
        .btn-pdf { display: block; width: 100%; padding: 12px; margin-top: 10px; background: #534AB7; border: none; border-radius: 6px; color: #fff; cursor: pointer; font-size: 14px; font-weight: 500; text-align: center; text-decoration: none; }
        .btn-pdf:hover { background: #3C3489; }
    </style>
</head>
<body>
<div id="app">
    <div class="result-header">
        <div class="primary-badge" style="background: {{ $result['bg'][$result['primary']] }}; color: {{ $result['colors'][$result['primary']] }}">
            Tipe {{ $result['primary'] }} — {{ $result['primaryName'] }}
        </div>
        <div style="font-size: 22px; font-weight: 500; color: #333; margin-bottom: 6px">
            {{ $result['primarySub'] }}
        </div>
        <div style="font-size: 14px; color: #666">
            Skor: D={{ $result['percentages']['D'] }}% · I={{ $result['percentages']['I'] }}% · S={{ $result['percentages']['S'] }}% · C={{ $result['percentages']['C'] }}%
        </div>
    </div>

    <div class="disc-chart">
        @foreach(['D', 'I', 'S', 'C'] as $type)
            @php
                $maxPct = max($result['percentages']);
                $height = $maxPct > 0 ? round(($result['percentages'][$type] / $maxPct) * 60) + 8 : 8;
            @endphp
            <div class="disc-card">
                <div class="bar-wrap">
                    <div class="bar" style="height: {{ $height }}px; background: {{ $result['colors'][$type] }}"></div>
                </div>
                <div class="disc-letter" style="color: {{ $result['colors'][$type] }}">{{ $type }}</div>
                <div class="disc-score" style="color: {{ $result['colors'][$type] }}">{{ $result['percentages'][$type] }}%</div>
                <div class="disc-label">
                    {{ $type === 'D' ? 'Dominance' : ($type === 'I' ? 'Influence' : ($type === 'S' ? 'Steadiness' : 'Conscientiousness')) }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="section-title">Ciri khas kamu</div>
    <div class="trait-grid">
        @foreach($result['traits'] as $trait)
            <div class="trait-item">✓ {{ $trait }}</div>
        @endforeach
    </div>

    <div class="section-title">Gambaran kepribadian</div>
    <div class="desc-box">{{ $result['desc'] }}</div>

    <div class="section-title">Gaya kerja</div>
    <div class="desc-box">{{ $result['work'] }}</div>

    <a href="{{ route('disc.pdf') }}" class="btn-pdf">📄 Download PDF</a>
    <form action="{{ route('disc.reset') }}" method="POST">
        @csrf
        <button type="submit" class="btn-restart">Ulangi tes dari awal</button>
    </form>
</div>
</body>
</html>
