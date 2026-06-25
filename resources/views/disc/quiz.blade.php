<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tes DISC - Soal {{ $current }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f5f5f5; }
        #app { padding: 1.5rem 0; max-width: 680px; margin: 0 auto; }
        .progress-bar { height: 4px; background: #e0e0e0; border-radius: 2px; margin-bottom: 2rem; }
        .progress-fill { height: 100%; background: #534AB7; border-radius: 2px; transition: width 0.3s; }
        .q-counter { font-size: 13px; color: #666; margin-bottom: 0.5rem; }
        .q-number { font-size: 22px; font-weight: 500; color: #333; margin-bottom: 1.5rem; }
        .option { display: block; width: 100%; text-align: left; padding: 1rem 1.25rem; margin-bottom: 10px; background: #fff; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 15px; color: #333; line-height: 1.5; transition: all 0.15s; }
        .option:hover { border-color: #534AB7; background: #f5f5f5; }
        .option.selected { border: 2px solid #534AB7; background: #EEEDFE; color: #3C3489; }
        .nav { display: flex; gap: 10px; margin-top: 1.5rem; }
        .nav button, .nav a { flex: 1; padding: 10px; text-decoration: none; display: block; text-align: center; }
        .btn-back { background: transparent; border: 1px solid #ddd; border-radius: 6px; color: #666; cursor: pointer; font-size: 14px; }
        .btn-next { background: #534AB7; border: none; border-radius: 6px; color: #fff; cursor: pointer; font-size: 14px; font-weight: 500; }
        .btn-next:disabled { background: #ccc; cursor: not-allowed; }
        .btn-next:disabled:hover { background: #ccc; }
        .btn-start { background: #534AB7; border: none; border-radius: 6px; color: #fff; cursor: pointer; font-size: 14px; font-weight: 500; }
    </style>
</head>
<body>
<div id="app">
    <div class="progress-bar">
        <div class="progress-fill" style="width: {{ ($current - 1) / 90 * 100 }}%"></div>
    </div>

    <div class="q-counter">Soal {{ $current }} dari {{ $total }}</div>
    <div class="q-number">Soal {{ $current }}</div>

    <form action="{{ route('disc.submit') }}" method="POST" id="quizForm">
        @csrf
        <input type="hidden" name="current" value="{{ $current }}">

        <button type="button" class="option {{ $selectedAnswer === 1 ? 'selected' : '' }}" onclick="selectOption(1)">
            1. {{ $question['a'] }}
        </button>
        <button type="button" class="option {{ $selectedAnswer === 2 ? 'selected' : '' }}" onclick="selectOption(2)">
            2. {{ $question['b'] }}
        </button>

        <input type="hidden" name="answer" id="selectedAnswer" value="{{ $selectedAnswer ?? '' }}">

        <div class="nav">
            @if($current > 1)
                <a href="{{ route('disc.prev', ['current' => $current]) }}" class="btn-back">← Kembali</a>
            @else
                <a href="{{ route('disc.intro') }}" class="btn-back">← Kembali</a>
            @endif
            <button type="submit" class="btn-next" id="btnNext" @if(!$selectedAnswer) disabled @endif>
                {{ $current >= 90 ? 'Lihat Hasil →' : 'Lanjut →' }}
            </button>
        </div>
    </form>
</div>

<script>
function selectOption(n) {
    document.getElementById('selectedAnswer').value = n;
    document.querySelectorAll('.option').forEach(el => el.classList.remove('selected'));
    event.target.classList.add('selected');
    document.getElementById('btnNext').disabled = false;
}
</script>
</body>
</html>
