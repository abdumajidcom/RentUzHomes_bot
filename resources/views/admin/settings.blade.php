@extends('admin.layout')
@section('content')
    <h4 class="mb-4">⚙️ Настройки</h4>
    <div class="card">
        <div class="card-body">
            <form method="POST" action="/admin/settings">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Admin Chat ID</label>
                    <input type="text" name="admin_chat_id" class="form-control" value="{{ $settings['admin_chat_id'] }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Ссылка на канал</label>
                    <input type="text" name="channel_link" class="form-control" value="{{ $settings['channel_link'] }}">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Xush kelibsiz (O'zbek)</label>
                        <textarea name="welcome_text_uz" class="form-control" rows="3">{{ $settings['welcome_text_uz'] }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Добро пожаловать (Русский)</label>
                        <textarea name="welcome_text_ru" class="form-control" rows="3">{{ $settings['welcome_text_ru'] }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tugash matni (O'zbek)</label>
                        <textarea name="completed_text_uz" class="form-control" rows="3">{{ $settings['completed_text_uz'] }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Конечный текст(Русский)</label>
                        <textarea name="completed_text_ru" class="form-control" rows="3">{{ $settings['completed_text_ru'] }}</textarea>
                    </div>
                </div>
                <button class="btn btn-primary">💾 Сохранять</button>
            </form>
        </div>
    </div>
@endsection
