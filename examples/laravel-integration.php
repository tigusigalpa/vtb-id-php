<?php

/**
 * Пример полной интеграции с Laravel Auth
 */

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tigusigalpa\VTBID\Facades\VTBID;
use Tigusigalpa\VTBID\Exceptions\VTBIDException;

class VTBIDAuthController extends Controller
{
    /**
     * Перенаправление на VTB ID для авторизации
     */
    public function redirect()
    {
        $state = VTBID::generateState();
        session(['vtbid_state' => $state]);
        
        return redirect(VTBID::getAuthorizationUrl($state));
    }

    /**
     * Обработка callback от VTB ID
     */
    public function callback(Request $request)
    {
        $code = $request->input('code');
        $state = $request->input('state');
        $error = $request->input('error');

        // Проверка на ошибки
        if ($error) {
            return redirect()->route('login')
                ->with('error', 'VTB ID Error: ' . $error);
        }

        // Проверка state для защиты от CSRF
        if (!$code || session('vtbid_state') !== $state) {
            return redirect()->route('login')
                ->with('error', 'Invalid authorization request');
        }

        session()->forget('vtbid_state');

        try {
            // Получение токена
            $tokenData = VTBID::getAccessToken($code);
            
            // Получение данных пользователя
            $userData = VTBID::getUserData($tokenData['access_token']);
            
            // Создание или обновление пользователя
            $user = $this->findOrCreateUser($userData);
            
            // Авторизация пользователя
            Auth::login($user, true);
            
            // Сохранение токенов (опционально)
            session([
                'vtbid_access_token' => $tokenData['access_token'],
                'vtbid_refresh_token' => $tokenData['refresh_token'] ?? null,
            ]);
            
            return redirect()->intended('dashboard')
                ->with('success', 'Вы успешно вошли через VTB ID');
                
        } catch (VTBIDException $e) {
            \Log::error('VTB ID Authentication Error', [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
            ]);
            
            return redirect()->route('login')
                ->with('error', 'Ошибка авторизации через VTB ID');
        }
    }

    /**
     * Поиск или создание пользователя
     */
    protected function findOrCreateUser($vtbUser): User
    {
        // Поиск по VTB ID
        $user = User::where('vtb_id', $vtbUser->sub)->first();
        
        if ($user) {
            // Обновление данных существующего пользователя
            $user->update([
                'name' => $vtbUser->name,
                'surname' => $vtbUser->surname,
                'patronymic' => $vtbUser->patronymic,
                'email' => $vtbUser->email,
                'phone' => $vtbUser->mainMobilePhone,
            ]);
            
            return $user;
        }
        
        // Поиск по email
        $user = User::where('email', $vtbUser->email)->first();
        
        if ($user) {
            // Привязка VTB ID к существующему пользователю
            $user->update(['vtb_id' => $vtbUser->sub]);
            return $user;
        }
        
        // Создание нового пользователя
        return User::create([
            'vtb_id' => $vtbUser->sub,
            'name' => $vtbUser->name,
            'surname' => $vtbUser->surname,
            'patronymic' => $vtbUser->patronymic,
            'email' => $vtbUser->email,
            'phone' => $vtbUser->mainMobilePhone,
            'email_verified_at' => $vtbUser->emailVerified ? now() : null,
        ]);
    }

    /**
     * Выход из системы с отзывом токена
     */
    public function logout(Request $request)
    {
        $accessToken = session('vtbid_access_token');
        
        if ($accessToken) {
            try {
                VTBID::revokeToken($accessToken);
            } catch (VTBIDException $e) {
                \Log::warning('Failed to revoke VTB ID token', [
                    'error' => $e->getMessage(),
                ]);
            }
        }
        
        session()->forget(['vtbid_access_token', 'vtbid_refresh_token']);
        
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}
