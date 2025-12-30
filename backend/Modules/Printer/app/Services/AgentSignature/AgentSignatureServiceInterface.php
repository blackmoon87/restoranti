<?php

namespace Modules\Printer\Services\AgentSignature;

interface AgentSignatureServiceInterface
{
    /**
     * Generate signature
     *
     * @param string $agentId
     * @param string $secret
     * @param array $payload
     * @return string
     */
    public function generateSignature(string $agentId, string $secret, array $payload): string;

    /**
     * Verify signature
     * @param string $agentId
     * @param string $secret
     * @param array $payload
     * @param string $providedSignature
     * @return bool
     */
    public function verifySignature(string $agentId, string $secret, array $payload, string $providedSignature): bool;
}
