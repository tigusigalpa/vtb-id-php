<?php

namespace Tigusigalpa\VTBID\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Tigusigalpa\VTBID\VTBIDClient;
use Tigusigalpa\VTBID\Exceptions\VTBIDException;

class VTBIDController extends Controller
{
    protected VTBIDClient $client;

    public function __construct(VTBIDClient $client)
    {
        $this->client = $client;
    }

    public function redirect(Request $request)
    {
        $state = $this->client->generateState();
        
        session(['vtbid_state' => $state]);
        
        $authUrl = $this->client->getAuthorizationUrl($state);
        
        return redirect($authUrl);
    }

    public function callback(Request $request)
    {
        $code = $request->input('code');
        $state = $request->input('state');
        $error = $request->input('error');
        $errorDescription = $request->input('error_description');

        if ($error) {
            return $this->handleError($error, $errorDescription);
        }

        if (!$code) {
            return $this->handleError('missing_code', 'Authorization code is missing');
        }

        $sessionState = session('vtbid_state');
        if (!$sessionState || $sessionState !== $state) {
            return $this->handleError('invalid_state', 'State parameter mismatch');
        }

        session()->forget('vtbid_state');

        try {
            $tokenData = $this->client->getAccessToken($code);
            
            $userData = $this->client->getUserData($tokenData['access_token']);
            
            session([
                'vtbid_access_token' => $tokenData['access_token'],
                'vtbid_refresh_token' => $tokenData['refresh_token'] ?? null,
                'vtbid_expires_in' => $tokenData['expires_in'] ?? null,
                'vtbid_user' => $userData->toArray(),
            ]);

            return $this->handleSuccess($userData, $tokenData);
        } catch (VTBIDException $e) {
            return $this->handleError('authentication_failed', $e->getMessage());
        }
    }

    protected function handleSuccess($userData, $tokenData)
    {
        return redirect()->route('vtbid.success');
    }

    protected function handleError(string $error, ?string $description = null)
    {
        return redirect()->route('vtbid.error')
            ->with('error', $error)
            ->with('error_description', $description);
    }
}
