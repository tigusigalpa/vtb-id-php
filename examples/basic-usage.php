<?php

/**
 * Базовый пример использования VTB ID Package
 * 
 * Этот файл демонстрирует основные сценарии использования пакета
 */

use Tigusigalpa\VTBID\VTBIDClient;
use Tigusigalpa\VTBID\Facades\VTBID;
use Tigusigalpa\VTBID\Exceptions\VTBIDException;

// Пример 1: Создание клиента вручную
$client = new VTBIDClient([
    'client_id' => 'your_client_id',
    'client_secret' => 'your_client_secret',
    'redirect_uri' => 'https://your-domain.com/callback',
]);

// Пример 2: Генерация URL авторизации
$state = $client->generateState();
session(['vtbid_state' => $state]);
$authUrl = $client->getAuthorizationUrl($state);
// Перенаправьте пользователя на $authUrl

// Пример 3: Обработка callback
$code = $_GET['code'] ?? null;
$state = $_GET['state'] ?? null;

if ($code && $state === session('vtbid_state')) {
    try {
        // Получение токена
        $tokenData = $client->getAccessToken($code);
        /*
        $tokenData = [
            'access_token' => '...',
            'refresh_token' => '...',
            'expires_in' => 3600,
            'token_type' => 'Bearer'
        ]
        */
        
        // Получение данных пользователя
        $userData = $client->getUserData($tokenData['access_token']);
        
        // Доступ к данным
        echo "Имя: " . $userData->name . "\n";
        echo "Фамилия: " . $userData->surname . "\n";
        echo "Email: " . $userData->email . "\n";
        echo "Телефон: " . $userData->mainMobilePhone . "\n";
        echo "Полное имя: " . $userData->getFullName() . "\n";
        
        // Сохранение в сессию
        session([
            'vtbid_access_token' => $tokenData['access_token'],
            'vtbid_refresh_token' => $tokenData['refresh_token'],
            'vtbid_user' => $userData->toArray(),
        ]);
        
    } catch (VTBIDException $e) {
        echo "Ошибка: " . $e->getMessage();
    }
}

// Пример 4: Использование Facade (в Laravel)
// $authUrl = VTBID::getAuthorizationUrl();
// $tokenData = VTBID::getAccessToken($code);
// $userData = VTBID::getUserData($accessToken);

// Пример 5: Обновление токена
try {
    $refreshToken = session('vtbid_refresh_token');
    $newTokenData = $client->refreshAccessToken($refreshToken);
    
    session([
        'vtbid_access_token' => $newTokenData['access_token'],
        'vtbid_refresh_token' => $newTokenData['refresh_token'] ?? $refreshToken,
    ]);
} catch (VTBIDException $e) {
    // Токен истек, нужна повторная авторизация
}

// Пример 6: Отзыв токена (logout)
try {
    $accessToken = session('vtbid_access_token');
    $client->revokeToken($accessToken, 'access_token');
    
    session()->forget(['vtbid_access_token', 'vtbid_refresh_token', 'vtbid_user']);
} catch (VTBIDException $e) {
    // Обработка ошибки
}
