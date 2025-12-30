<?php

namespace Modules\Printer\Services\AgentSignature;

class AgentSignatureService implements AgentSignatureServiceInterface
{
    /** @inheritDoc */
    public function verifySignature(string $agentId, string $secret, array $payload, string $providedSignature): bool
    {
        $expectedSignature = $this->generateSignature($agentId, $secret, $payload);
        return hash_equals($expectedSignature, $providedSignature);
    }

    /** @inheritDoc */
    public function generateSignature(string $agentId, string $secret, array $payload): string
    {
        $message = $agentId . ':' . json_encode($payload);
        return hash_hmac('sha256', $message, $secret);
    }
}
