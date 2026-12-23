<?php

namespace App\Providers;

use App\Models\Commitment;
use App\Models\CustomPractice;
use App\Models\Mantra;
use App\Models\MeritDedication;
use App\Models\PrayerRequest;
use App\Models\SocialPost;
use App\Policies\CommitmentPolicy;
use App\Policies\CustomPracticePolicy;
use App\Policies\MantraPolicy;
use App\Policies\MeritDedicationPolicy;
use App\Policies\PrayerRequestPolicy;
use App\Policies\SocialPostPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        Gate::policy(Mantra::class, MantraPolicy::class);
        Gate::policy(Commitment::class, CommitmentPolicy::class);
        Gate::policy(PrayerRequest::class, PrayerRequestPolicy::class);
        Gate::policy(MeritDedication::class, MeritDedicationPolicy::class);
        Gate::policy(SocialPost::class, SocialPostPolicy::class);
        Gate::policy(CustomPractice::class, CustomPracticePolicy::class);

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(Str::transliterate(Str::lower($request->string('email')).'|'.$request->ip()));
        });

        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('custom-practice-likes', fn (Request $request) => Limit::perMinute(30)->by($request->ip()));

        RateLimiter::for('commitments', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('prayer-requests', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('dedications', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));
        RateLimiter::for('contact', fn (Request $request) => Limit::perMinute(3)->by($request->ip()));
    }
}
