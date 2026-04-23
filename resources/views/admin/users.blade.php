@extends('admin.layout')
@section('content')
    <h4 class="mb-4">👥 Foydalanuvchilar</h4>
    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                <tr>
                    <th>Ism</th><th>Telefon</th><th>Viloyat</th><th>Yosh</th>
                    <th>Ish joyi</th><th>Byudjet</th><th>Sana</th><th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->full_name }}</td>
                        <td>{{ $user->phone }}</td>
                        <td>{{ $user->region }}</td>
                        <td>{{ $user->age }}</td>
                        <td>{{ $user->workplace }}</td>
                        <td>{{ $user->budget_min }} - {{ $user->budget_max }} $</td>
                        <td>{{ $user->created_at->format('d.m.Y') }}</td>
                        <td>
                            <form method="POST" action="/admin/users/{{ $user->id }}" onsubmit="return confirm('O\'chirasizmi?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">O'chir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
@endsection
