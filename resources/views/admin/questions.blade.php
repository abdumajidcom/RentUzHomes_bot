@extends('admin.layout')
@section('content')
    <h4 class="mb-4">❓ Вопросы</h4>

    {{-- Yangi savol qo'shish --}}
    <div class="card mb-4">
        <div class="card-header"><b>➕ Добавить новый вопрос</b></div>
        <div class="card-body">
            <form method="POST" action="/admin/questions">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Key (masalan: full_name)</label>
                        <input type="text" name="key" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Turi</label>
                        <select name="type" class="form-control">
                            <option value="text">Matn</option>
                            <option value="number">Raqam</option>
                            <option value="phone">Telefon</option>
                            <option value="choice">Tanlov</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Заказ (order)</label>
                        <input type="number" name="order" class="form-control" value="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Savol matni (O'zbek)</label>
                        <textarea name="text_uz" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Текст вопроса (Русский)</label>
                        <textarea name="text_ru" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Variantlar (O'zbek, har biri yangi qatorda)</label>
                        <textarea name="options_uz" class="form-control" rows="3" placeholder="Variant 1&#10;Variant 2&#10;Variant 3"></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Параметры (Русский, каждый с новой строки)</label>
                        <textarea name="options_ru" class="form-control" rows="3" placeholder="Вариант 1&#10;Вариант 2&#10;Вариант 3"></textarea>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" checked>
                            <label class="form-check-label" for="is_active">Активный</label>
                        </div>
                    </div>
                </div>
                <button class="btn btn-success">➕ Добавлять</button>
            </form>
        </div>
    </div>

    {{-- Savollar ro'yxati --}}
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                <tr>
                    <th>#</th><th>Key</th><th>Вопрос (UZ)</th><th>Тип</th><th>Активный</th><th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($questions as $q)
                    <tr>
                        <td>{{ $q->order }}</td>
                        <td><code>{{ $q->key }}</code></td>
                        <td>{{ $q->text_uz }}</td>
                        <td><span class="badge bg-secondary">{{ $q->type }}</span></td>
                        <td>{{ $q->is_active ? '✅' : '❌' }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" data-bs-toggle="collapse" data-bs-target="#edit-{{ $q->id }}">✏️</button>
                            <form method="POST" action="/admin/questions/{{ $q->id }}" style="display:inline" onsubmit="return confirm('O\'chirasizmi?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    {{-- Tahrirlash formasi --}}
                    <tr class="collapse" id="edit-{{ $q->id }}">
                        <td colspan="6" class="bg-light">
                            <form method="POST" action="/admin/questions/{{ $q->id }}">
                                @csrf
                                <div class="row p-2">
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label">Turi</label>
                                        <select name="type" class="form-control">
                                            <option value="text" {{ $q->type === 'text' ? 'selected' : '' }}>Текст</option>
                                            <option value="number" {{ $q->type === 'number' ? 'selected' : '' }}>Число</option>
                                            <option value="phone" {{ $q->type === 'phone' ? 'selected' : '' }}>Telefon</option>
                                            <option value="choice" {{ $q->type === 'choice' ? 'selected' : '' }}>Выбор</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label">Tartib</label>
                                        <input type="number" name="order" class="form-control" value="{{ $q->order }}">
                                    </div>
                                    <div class="col-md-4 mb-2 d-flex align-items-end">
                                        <div class="form-check">
                                            <input type="checkbox" name="is_active" class="form-check-input" {{ $q->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label">Активный</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label">Вопрос (UZ)</label>
                                        <textarea name="text_uz" class="form-control" rows="2">{{ $q->text_uz }}</textarea>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label">Вопрос (RU)</label>
                                        <textarea name="text_ru" class="form-control" rows="2">{{ $q->text_ru }}</textarea>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label">Варианты (UZ)</label>
                                        <textarea name="options_uz" class="form-control" rows="3">{{ is_array($q->options_uz) ? implode("\n", $q->options_uz) : '' }}</textarea>
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label">Варианты (RU)</label>
                                        <textarea name="options_ru" class="form-control" rows="3">{{ is_array($q->options_ru) ? implode("\n", $q->options_ru) : '' }}</textarea>
                                    </div>
                                    <div class="col-12">
                                        <button class="btn btn-primary">💾 Сохранять</button>
                                    </div>
                                </div>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
