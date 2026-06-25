<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes DISC - Tes Kepribadian Psikologi</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f5f5f5; }
        #app { padding: 1.5rem 0; max-width: 680px; margin: 0 auto; }
        .intro-title { font-size: 22px; font-weight: 500; margin-bottom: 1rem; color: #333; text-align: center; }
        .intro-desc { font-size: 15px; color: #666; line-height: 1.7; margin-bottom: 1.5rem; text-align: center; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 1.5rem; }
        .info-card { background: #f5f5f5; border-radius: 6px; padding: 12px; font-size: 13px; }
        .info-letter { font-size: 18px; font-weight: 500; margin-bottom: 2px; }
        .btn-start { width: 100%; padding: 14px; background: #534AB7; border: none; border-radius: 6px; color: #fff; font-size: 15px; font-weight: 500; cursor: pointer; transition: background 0.2s; }
        .btn-start:hover { background: #3C3489; }
    </style>
</head>
<body>
<div id="app">
    <h1 class="intro-title">Tes Kepribadian Psikologi</h1>
    <p class="intro-desc">Tes ini terdiri dari 90 pasang pernyataan. Pilih pernyataan yang paling menggambarkan diri kamu. Tidak ada jawaban benar atau salah. Waktu pengerjaan sekitar 40 menit.</p>

    <div class="info-grid">
        <div class="info-card"><div class="info-letter" style="color: #534AB7">D</div><div>Dominance — kepemimpinan & ketegasan</div></div>
        <div class="info-card"><div class="info-letter" style="color: #D85A30">I</div><div>Influence — sosial & antusias</div></div>
        <div class="info-card"><div class="info-letter" style="color: #1D9E75">S</div><div>Steadiness — sabar & konsisten</div></div>
        <div class="info-card"><div class="info-letter" style="color: #BA7517">C</div><div>Conscientiousness — teliti & analitis</div></div>
    </div>

    <form action="{{ route('disc.submit') }}" method="POST" style="display: inline;">
        @csrf
        <input type="hidden" name="current" value="1">
        <input type="hidden" name="answer" value="1">
        <button type="submit" class="btn-start">Mulai Tes →</button>
    </form>
</div>
</body>
</html>
