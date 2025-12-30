<?php

namespace Modules\Printer\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Printer\Models\PrintAgent;
use Modules\Printer\Services\AgentSignature\AgentSignatureServiceInterface;

class ValidateAgentSignature
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {

        $agentId = $request->header('X-Agent-ID');
        $signature = $request->header('X-Signature');

        if (!$agentId || !$signature) {
            return response()->json(['error' => 'Missing headers'], 401);
        }

        // Get agent from database
        $agent = PrintAgent::query()->where('agent_id', $agentId)->first();
        if (!$agent) {
            return response()->json(['error' => 'Agent not found'], 404);
        }

        // Verify signature
        $payload = $request->all();
        if (!app(AgentSignatureServiceInterface::class)->verifySignature($agentId, $agent->secret, $payload, $signature)) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $request->merge(['agent' => $agent]);

        return $next($request);
    }
}
