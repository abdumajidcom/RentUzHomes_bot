<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ===== DASHBOARD =====
    public function dashboard()
    {
        $totalUsers     = User::count();
        $completedUsers = User::where('is_completed', true)->count();
        $todayUsers     = User::whereDate('created_at', today())->count();

        return view('admin.dashboard', compact('totalUsers', 'completedUsers', 'todayUsers'));
    }

    // ===== FOYDALANUVCHILAR =====
    public function users()
    {
        $users = User::where('is_completed', true)->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'Foydalanuvchi o\'chirildi!');
    }

    // ===== SAVOLLAR =====
    public function questions()
    {
        $questions = Question::orderBy('order')->get();
        return view('admin.questions', compact('questions'));
    }

    public function storeQuestion(Request $request)
    {
        Question::create([
            'key'        => $request->key,
            'text_uz'    => $request->text_uz,
            'text_ru'    => $request->text_ru,
            'type'       => $request->type,
            'options_uz' => $request->type === 'choice' ? explode("\n", trim($request->options_uz)) : null,
            'options_ru' => $request->type === 'choice' ? explode("\n", trim($request->options_ru)) : null,
            'order'      => $request->order ?? 0,
            'is_active'  => $request->has('is_active'),
        ]);
        return back()->with('success', 'Savol qo\'shildi!');
    }

    public function updateQuestion(Request $request, $id)
    {
        $question = Question::findOrFail($id);
        $question->update([
            'text_uz'    => $request->text_uz,
            'text_ru'    => $request->text_ru,
            'type'       => $request->type,
            'options_uz' => $request->type === 'choice' ? explode("\n", trim($request->options_uz)) : null,
            'options_ru' => $request->type === 'choice' ? explode("\n", trim($request->options_ru)) : null,
            'order'      => $request->order ?? 0,
            'is_active'  => $request->has('is_active'),
        ]);
        return back()->with('success', 'Savol yangilandi!');
    }

    public function deleteQuestion($id)
    {
        Question::findOrFail($id)->delete();
        return back()->with('success', 'Savol o\'chirildi!');
    }

    // ===== SOZLAMALAR =====
    public function settings()
    {
        $settings = [
            'admin_chat_id'      => Setting::get('admin_chat_id', ''),
            'channel_link'       => Setting::get('channel_link', ''),
            'welcome_text_uz'    => Setting::get('welcome_text_uz', ''),
            'welcome_text_ru'    => Setting::get('welcome_text_ru', ''),
            'completed_text_uz'  => Setting::get('completed_text_uz', ''),
            'completed_text_ru'  => Setting::get('completed_text_ru', ''),
        ];
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $keys = ['admin_chat_id', 'channel_link', 'welcome_text_uz', 'welcome_text_ru', 'completed_text_uz', 'completed_text_ru'];
        foreach ($keys as $key) {
            Setting::set($key, $request->input($key, ''));
        }
        return back()->with('success', 'Sozlamalar saqlandi!');
    }
}
