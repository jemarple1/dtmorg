<?php

namespace App\Http\Middleware;

use App\Services\CommitmentTokenService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveCommitmentToken
{
    public function __construct(private CommitmentTokenService $tokens) {}

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = (string) $request->route('token');
        $commitment = $this->tokens->findCommitment($token);

        if (! $commitment) {
            abort(404);
        }

        $request->attributes->set('commitment', $commitment);
        $request->attributes->set('commitment_token', $token);

        return $next($request);
    }
}
