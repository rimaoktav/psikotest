<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Tes DISC - Tipe {{ $result['primary'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6; color: #333; }
        .container { max-width: 700px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; padding: 20px 0; border-bottom: 2px solid #534AB7; margin-bottom: 20px; }
        .header h1 { color: #534AB7; margin: 0; }
        .badge { display: inline-block; padding: 8px 20px; border-radius: 8px; font-size: 16px; font-weight: bold; margin: 10px 0; }
        .score-display { font-size: 18px; text-align: center; margin: 15px 0; color: #666; }
        .section { margin: 25px 0; }
        .section-title { font-size: 18px; font-weight: bold; color: #534AB7; margin-bottom: 10px; border-bottom: 1px solid #e0e0e0; padding-bottom: 5px; }
        .trait-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .trait-item { background: #f5f5f5; padding: 10px; border-radius: 5px; }
        .desc-box { background: #f9f9f9; padding: 15px; border-left: 4px solid #534AB7; border-radius: 5px; }
        .chart { margin: 20px 0; }
        .chart-row { display: flex; align-items: center; margin: 10px 0; }
        .chart-label { width: 150px; font-weight: bold; }
        .chart-bar-area { flex: 1; background: #e0e0e0; height: 25px; border-radius: 5px; overflow: hidden; }
        .chart-bar { height: 100%; transition: width 0.3s; }
        .chart-value { width: 60px; text-align: right; margin-left: 10px; font-weight: bold; }
        .footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #e0e0e0; text-align: center; font-size: 12px; color: #999; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Hasil Tes DISC</h1>
        <p>Tes Kepribadian Psikologi</p>
    </div>

    <div style="text-align: center;">
        <div class="badge" style="background: {{ $result['bg'][$result['primary']] }}; color: {{ $result['colors'][$result['primary']] }}">
            Tipe {{ $result['primary'] }} — {{ $result['primaryName'] }}
        </div>
        <h2 style="margin: 10px 0;">{{ $result['primarySub'] }}</h2>
        <div class="score-display">
            Skor: D={{ $result['percentages']['D'] }}% · I={{ $result['percentages']['I'] }}% · S={{ $result['percentages']['S'] }}% · C={{ $result['percentages']['C'] }}%
        </div>
    </div>

    <div class="section">
        <div class="section-title">Skor DISC</div>
        <div class="chart">
            @foreach(['D', 'I', 'S', 'C'] as $type)
                <div class="chart-row">
                    <div class="chart-label" style="color: {{ $result['colors'][$type] }}">{{ $type }} - {{ $result['primaryName'] == ['D' => 'Dominance', 'I' => 'Influence', 'S' => 'Steadiness', 'C' => 'Conscientiousness'][$type] }}</div>
                    <div class="chart-bar-area">
                        <div class="chart-bar" style="width: {{ $result['percentages'][$type] }}%; background: {{ $result['colors'][$type] }}"></div>
                    </div>
                    <div class="chart-value">{{ $result['percentages'][$type] }}%</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="section">
        <div class="section-title">Ciri Khas</div>
        <div class="trait-grid">
            @foreach($result['traits'] as $trait)
                <div class="trait-item">✓ {{ $trait }}</div>
            @endforeach
        </div>
    </div>

    <div class="section">
        <div class="section-title">Gambaran Kepribadian</div>
        <div class="desc-box">{{ $result['desc'] }}</div>
    </div>

    <div class="section">
        <div class="section-title">Gaya Kerja</div>
        <div class="desc-box">{{ $result['work'] }}</div>
    </div>

    <div class="footer">
        <p>Tes DISC ini terdiri dari 90 pasang pernyataan psikologi.</p>
        <p>Hasil ini bersifat informasional dan untuk pengembangan diri.</p>
        <p>Generated on {{ date('d M Y H:i') }}</p>
    </div>
</div>
</body>
</html>
