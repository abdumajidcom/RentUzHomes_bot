@extends('admin.layout')
@section('content')
    <h4 class="mb-4">📊 Dashboard</h4>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5>Всего пользователей</h5>
                    <h2>{{ $totalUsers }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5>Те, кто заполнил анкету</h5>
                    <h2>{{ $completedUsers }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5>Добавлено сегодня</h5>
                    <h2>{{ $todayUsers }}</h2>
                </div>
            </div>
        </div>
    </div>
@endsection
