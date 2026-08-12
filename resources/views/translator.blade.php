<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ИИ Переводчик Сигналов Животных</title>

    <!-- ПОЛНАЯ АВТОНОМНОСТЬ: Подключаем CSS и JS из локальной папки public вашего проекта -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-2xl w-full bg-white p-8 rounded-2xl shadow-xl border border-gray-100" x-data="translatorForm()">
        <h1 class="text-3xl font-extrabold mb-2 text-gray-900 tracking-tight">🐾 ИИ-Переводчик сигналов</h1>
        <p class="text-sm text-gray-500 mb-8">Интерактивная система этологического анализа на базе Gemini PHP SDK.</p>

        <!-- Критическая ошибка сервера/сети -->
        <div x-show="globalError" x-text="globalError" class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg" x-transition></div>

        <form @submit.prevent="submitForm" class="space-y-5">
            <!-- Выбор животного -->
            <div>
                <label class="block text-sm font-semibold text-gray-700">Вид животного</label>
                <select name="species" x-model="formData.species" @change="onSpeciesChange" class="mt-1 block w-full rounded-xl border border-gray-300 p-3 bg-gray-50">
                    <option value="">-- Выберите животное --</option>
                    <option value="кошка">Кошка</option>
                    <option value="собака">Собака</option>
                    <option value="корова">Корова</option>
                </select>
                <span class="text-xs text-red-500 mt-1 block" x-text="errors.species"></span>
            </div>

            <!-- Динамический выбор звука -->
            <div>
                <label class="block text-sm font-semibold text-gray-700">Тип звука</label>
                <select name="sound_type" x-model="formData.sound_type" :disabled="!formData.species" class="mt-1 block w-full rounded-xl border border-gray-300 p-3 bg-gray-50 disabled:opacity-50">
                    <option value="">-- Сначала выберите животное --</option>
                    <template x-for="sound in sounds[formData.species]" :key="sound">
                        <option :value="sound" x-text="sound"></option>
                    </template>
                </select>
                <span class="text-xs text-red-500 mt-1 block" x-text="errors.sound_type"></span>
            </div>

            <!-- Динамическое описание поведения с подсказкой-примером -->
            <div>
                <label class="block text-sm font-semibold text-gray-700">Описание поведения</label>
                <textarea name="behavior" x-model="formData.behavior" rows="3" :placeholder="placeholders.behavior[formData.species] || 'Выберите животное для отображения подсказки...'" class="mt-1 block w-full rounded-xl border border-gray-300 p-3 bg-gray-50 border"></textarea>
                <span class="text-xs text-red-500 mt-1 block" x-text="errors.behavior"></span>
            </div>

            <!-- Динамический контекст с подсказкой-примером -->
            <div>
                <label class="block text-sm font-semibold text-gray-700">Контекст ситуации</label>
                <input type="text" name="context" x-model="formData.context" :placeholder="placeholders.context[formData.species] || 'Выберите животное для отображения подсказки...'" class="mt-1 block w-full rounded-xl border border-gray-300 p-3 bg-gray-50 border">
                <span class="text-xs text-red-500 mt-1 block" x-text="errors.context"></span>
            </div>

            <button type="submit" :disabled="loading" class="w-full bg-blue-600 text-white p-3 rounded-xl hover:bg-blue-700 font-semibold flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50">
                <span x-text="loading ? 'Анализируем нейросетью...' : 'Перевести сигнал'"></span>
            </button>
        </form>

        <!-- Блок вывода ответа (зеленый при успехе, желтый при нехватке данных) -->
        <div x-show="result" class="mt-8 p-6 rounded-2xl" :class="result?.confidence_score === 0 ? 'bg-amber-50 border border-amber-200' : 'bg-emerald-50/60 border border-emerald-200'" x-transition>
            <h3 class="text-xl font-bold mb-4" :class="result?.confidence_score === 0 ? 'text-amber-900' : 'text-emerald-900'" x-text="result?.confidence_score === 0 ? '⚠️ Внимание:' : '🎯 Результат перевода:'"></h3>
            <div class="space-y-3 text-sm text-gray-700">
                <p class="text-base"><strong :class="result?.confidence_score === 0 ? 'text-amber-900' : 'text-emerald-900'">Перевод:</strong> "<span x-text="result?.probable_translation"></span>"</p>
                <template x-if="result?.confidence_score > 0">
                    <p><strong>Уверенность:</strong> <span class="px-2 py-0.5 bg-emerald-200 text-emerald-800 rounded-sm font-semibold text-xs" x-text="(result.confidence_score * 100).toFixed(1) + '%'"></span></p>
                </template>
                <p x-show="result?.alternative_interpretations?.length"><strong>Альтернативы:</strong> <span x-text="result?.alternative_interpretations.join(', ')"></span></p>
                <p class="text-xs text-gray-500 mt-2 border-t pt-2" :class="result?.confidence_score === 0 ? 'border-amber-200' : 'border-emerald-200/60'">📚 <strong>Научное обоснование:</strong> <span x-text="result?.scientific_source"></span></p>
            </div>
        </div>
    </div>

    <script>
        function translatorForm() {
            return {
                formData: { species: '', sound_type: '', behavior: '', context: '' },
                sounds: {
                    'кошка': ['мяуканье', 'мурлыканье', 'шипение', 'урчание', 'завывание'],
                    'собака': ['лай', 'скуление', 'рычание', 'вой', 'вздох'],
                    'корова': ['мычание', 'фырканье', 'реветь', 'сопение']
                },
                placeholders: {
                    behavior: {
                        'кошка': 'Например: Ходит кругами около миски, задрав хвост трубой, трется мордой об углы...',
                        'собака': 'Например: Припадает на передние лапы, виляет хвостом из стороны в сторону, уши приподняты...',
                        'корова': 'Например: Стоит неподвижно у пустой кормушки, уши направлены вперед, смотрит на дверь...'
                    },
                    context: {
                        'кошка': 'Например: Время утреннего кормления задерживается на один час.',
                        'собака': 'Например: Хозяин взял в руки любимый резиновый мяч перед выходом.',
                        'корова': 'Например: Отделение теленка в соседний загон после утренней дойки.'
                    }
                },
                errors: {}, globalError: '', loading: false, result: null,
                onSpeciesChange() { this.formData.sound_type = ''; this.errors = {}; this.result = null; },
                async submitForm() {
                this.errors = {}; this.globalError = ''; this.result = null; this.loading = true;
                    try {
                        const response = await fetch('/api/translate-animal-signal', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify(this.formData)
                        });
                        const resData = await response.json();
                        if (!response.ok) {
                            if (response.status === 422) {
                                for (let key in resData.errors) { this.errors[key] = resData.errors[key]; }
                            } else { this.globalError = resData.error || 'Ошибка на стороне сервера.'; }
                            return;
                        }
                        this.result = resData.data;
                    } catch (err) { this.globalError = 'Сбой сети при отправке AJAX-запроса.'; }
                    finally { this.loading = false; }
                }
            }
        }
    </script>
</body>
</html>
