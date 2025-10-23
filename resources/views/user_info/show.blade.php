<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Информация о пользователе</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
        }
        .user-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #007bff;
        }
        .info-label {
            font-weight: bold;
            color: #666;
            font-size: 0.9em;
        }
        .info-value {
            font-size: 1.1em;
            margin-top: 5px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .no-info {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
        }
        .actions {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Информация о пользователе</h1>
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Панель управления</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                </form>
            </div>
        </div>

        <div class="user-card">
            <h2>{{ auth()->user()->name }}</h2>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
            <p><strong>Дата регистрации:</strong> {{ auth()->user()->created_at->format('d.m.Y') }}</p>
        </div>

        @if($userInfo)
            <h3>Физические данные</h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Возраст</div>
                    <div class="info-value">{{ $userInfo->age }} лет</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Рост</div>
                    <div class="info-value">{{ $userInfo->height }} см</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Вес</div>
                    <div class="info-value">{{ $userInfo->weight }} кг</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Пол</div>
                    <div class="info-value">{{ $userInfo->gender == 'male' ? 'Мужской' : 'Женский' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Уровень активности</div>
                    <div class="info-value">
                        @switch($userInfo->activity_level)
                            @case('sedentary') Малоподвижный @break
                            @case('moderate') Умеренная активность @break
                            @case('active') Активный @break
                            @default {{ $userInfo->activity_level }}
                        @endswitch
                    </div>
                </div>
            </div>

            <!-- Раздел Цели: убран блок "Темп изменения" -->
            <h3>Цели</h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Цель веса</div>
                    <div class="info-value">
                        @switch($userInfo->weight_goal)
                            @case('maintain') Сохранить вес @break
                            @case('lose') Снизить вес @break
                            @case('gain') Набрать вес @break
                            @default —
                        @endswitch
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Целевой вес</div>
                    <div class="info-value">{{ $userInfo->target_weight ? $userInfo->target_weight . ' кг' : '—' }}</div>
                </div>
            </div>

            <h3>Рассчитанные нормы</h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">BMI (ИМТ)</div>
                    <div class="info-value">
                        {{ $userInfo->bmi !== null ? number_format($userInfo->bmi, 2) : '—' }}
                        <span class="{{ $userInfo->bmi_color ?? '' }}" style="margin-left: 8px;">
                            {{ $userInfo->bmi_category ?? '' }}
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">BMR (базовый метаболизм)</div>
                    <div class="info-value">
                        {{ $userInfo->bmr !== null ? number_format($userInfo->bmr, 2) : '—' }} ккал
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Дневная норма калорий</div>
                    <div class="info-value">
                        {{ $userInfo->daily_calories_norm !== null ? number_format($userInfo->daily_calories_norm, 0) : '—' }} ккал
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Белки в день</div>
                    <div class="info-value">
                        {{ $userInfo->daily_protein_norm !== null ? number_format($userInfo->daily_protein_norm, 2) : '—' }} г
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Жиры в день</div>
                    <div class="info-value">
                        {{ $userInfo->daily_fat_norm !== null ? number_format($userInfo->daily_fat_norm, 2) : '—' }} г
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Углеводы в день</div>
                    <div class="info-value">
                        {{ $userInfo->daily_carbs_norm !== null ? number_format($userInfo->daily_carbs_norm, 2) : '—' }} г
                    </div>
                </div>
            </div>

            <div class="actions">
                <a href="#" class="btn btn-primary" onclick="showEditForm()">Редактировать данные</a>
                <form method="POST" action="{{ route('profile.info.destroy') }}" style="display: inline;" onsubmit="return confirm('Вы уверены, что хотите удалить все данные?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary">Удалить данные</button>
                </form>
            </div>
        @else
            <div class="no-info">
                <h3>Физические данные не заполнены</h3>
                <p>Заполните информацию о себе для расчета калорий</p>
                <a href="#" class="btn btn-success" onclick="showEditForm()">Заполнить данные</a>
            </div>
        @endif

        <!-- Форма редактирования (скрыта по умолчанию) -->
        <div id="editForm" style="display: none; margin-top: 30px; background: #f8f9fa; padding: 20px; border-radius: 12px;">
            <h3>{{ $userInfo ? 'Редактировать' : 'Заполнить' }} данные</h3>
            <form method="POST" action="{{ route('profile.info.store') }}">
                @csrf
                <div style="display: grid; grid-template-columns: 1fr; gap: 16px; margin-bottom: 20px;">
                    <div>
                        <label for="age">Возраст:</label>
                        <input type="number" id="age" name="age" value="{{ $userInfo->age ?? '' }}" min="1" max="120" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 12px;">
                    </div>
                    <div>
                        <label for="height">Рост (см):</label>
                        <input type="number" id="height" name="height" value="{{ $userInfo->height ?? '' }}" min="50" max="300" step="0.1" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 12px;">
                    </div>
                    <div>
                        <label for="weight">Вес (кг):</label>
                        <input type="number" id="weight" name="weight" value="{{ $userInfo->weight ?? '' }}" min="20" max="500" step="0.1" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 12px;">
                    </div>
                    <div>
                        <label for="gender">Пол:</label>
                        <select id="gender" name="gender" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 12px;">
                            <option value="">Выберите пол</option>
                            <option value="male" {{ ($userInfo->gender ?? '') == 'male' ? 'selected' : '' }}>Мужской</option>
                            <option value="female" {{ ($userInfo->gender ?? '') == 'female' ? 'selected' : '' }}>Женский</option>
                        </select>
                    </div>
                    <div>
                        <label for="activity_level">Уровень активности:</label>
                        <select id="activity_level" name="activity_level" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 12px;">
                            <option value="">Выберите уровень активности</option>
                            <option value="sedentary" {{ ($userInfo->activity_level ?? '') == 'sedentary' ? 'selected' : '' }}>Низкий (Сидячий) уровень (меньше 6000 шагов в день)</option>
                            <option value="moderate" {{ ($userInfo->activity_level ?? '') == 'moderate' ? 'selected' : '' }}>Средний (умеренный) уровень (3-5 дней в неделю / 10000 шагов + 2-3 тренировки)</option>
                            <option value="active" {{ ($userInfo->activity_level ?? '') == 'active' ? 'selected' : '' }}>Высокий (активный) уровень (от 10000 шагов в день + тренировки 6-7 дней)</option>
                        </select>
                    </div>
                    <div>
                        <label for="weight_goal">Цель веса:</label>
                        <select id="weight_goal" name="weight_goal" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 12px;">
                            <option value="">Выберите цель</option>
                            <option value="maintain" {{ ($userInfo->weight_goal ?? '') == 'maintain' ? 'selected' : '' }}>Сохранить вес</option>
                            <option value="lose" {{ ($userInfo->weight_goal ?? '') == 'lose' ? 'selected' : '' }}>Снизить вес</option>
                            <option value="gain" {{ ($userInfo->weight_goal ?? '') == 'gain' ? 'selected' : '' }}>Набрать вес</option>
                        </select>
                    </div>
                    <div>
                        <label for="target_weight">Целевой вес (кг, необязательно):</label>
                        <input type="number" id="target_weight" name="target_weight" value="{{ $userInfo->target_weight ?? '' }}" min="20" max="500" step="0.1" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 12px;">
                    </div>
                    <div>
                        <label for="goal_rate">Темп изменения (кг/нед., необязательно):</label>
                        <input type="number" id="goal_rate" name="goal_rate" value="{{ $userInfo->goal_rate ?? '' }}" min="0" max="2" step="0.1" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 12px;">
                    </div>
                </div>
                <div style="text-align: center;">
                    <button type="submit" class="btn btn-success">Сохранить</button>
                    <button type="button" class="btn btn-secondary" onclick="hideEditForm()">Отмена</button>
                </div>
            </form>
        </div>

        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-top: 20px;">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <script>
        function showEditForm() {
            document.getElementById('editForm').style.display = 'block';
        }

        function hideEditForm() {
            document.getElementById('editForm').style.display = 'none';
        }
    </script>
</body>
</html>
