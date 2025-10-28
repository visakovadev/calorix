<!DOCTYPE html>
<html lang="ru">
<head>
    
</head>
<body>
<div class="container">
    <div class="card">
        <div class="title">Учёт жидкости — сегодня ({{ $today }})</div>
        <div class="grid">
            <div class="row">
                <div>
                    <div class="muted">Итого за день</div>
                    <div class="value">{{ $totalMl }} мл</div>
                </div>
            </div>
            <div style="margin-top:8px;">
                <div class="muted">По категориям:</div>
                @if(!empty($totalsByType))
                    <ul class="muted">
                        @foreach($totalsByType as $type => $sum)
                            <li>{{ ucfirst($type) }} — {{ $sum }} мл</li>
                        @endforeach
                    </ul>
                @else
                    <div class="muted">Нет данных для разбивки.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="title">Добавить запись</div>
        <form method="POST" action="{{ route('drink.store') }}" class="grid">
            @csrf
            <label>
                <div class="muted">Тип</div>
                <select name="type" required>
                    <option value="water">Вода</option>
                    <option value="tea">Чай</option>
                    <option value="coffee">Кофе</option>
                    <option value="juice">Сок</option>
                    <option value="other">Другое</option>
                </select>
            </label>
            <label>
                <div class="muted">Объём (мл)</div>
                <input type="number" class="input" name="amount_ml" min="50" max="3000" step="50" required />
            </label>
            <label>
                <div class="muted">Время (необязательно)</div>
                <input type="datetime-local" class="input" name="logged_at" />
            </label>
            @if ($errors->any())
                <div class="danger">{{ $errors->first() }}</div>
            @endif
            <div class="actions">
                <button class="btn primary" type="submit">Сохранить</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="title">Сегодняшние записи</div>
        <div class="list">
            @forelse($intakes as $intake)
                <div class="item">
                    <div>
                        <div class="value">{{ $intake->amount_ml }} мл • {{ ucfirst($intake->type) }}</div>
                    </div>
                    <form method="POST" action="{{ route('drink.destroy', $intake->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn" type="submit">Удалить</button>
                    </form>
                </div>
            @empty
                <div class="muted">Пока нет записей за сегодня.</div>
            @endforelse
        </div>
    </div>
</div>
</body>
</html>
