<?php

namespace App\Providers;
use App\Models\Device;
USE Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
            Auth::viaRequest('device', function (Request $request) {
        $token = $request->bearerToken();

        if (!$token) {
            return null;
        }

        $tokenHash = hash('sha256', $token);

        return Device::where('realtime_token_hash', $tokenHash)
            ->where('is_active', true)
            ->first();
    });
    }
}
