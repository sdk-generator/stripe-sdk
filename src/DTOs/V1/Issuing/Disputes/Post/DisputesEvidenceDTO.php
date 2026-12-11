<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\Post;

/**
 * evidence_param
 *
 * Evidence provided for the dispute.
 */
final class DisputesEvidenceDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Issuing\Disputes\Post\Evidence\EvidenceCanceledDTO|\SDKGenerator\Runtime\Clear $canceled;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\Post\Evidence\EvidenceDuplicateDTO|\SDKGenerator\Runtime\Clear $duplicate;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\Post\Evidence\EvidenceFraudulentDTO|\SDKGenerator\Runtime\Clear $fraudulent;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\Post\Evidence\AsDescribedDTO|\SDKGenerator\Runtime\Clear $merchandise_not_as_described;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\Post\Evidence\ValidAuthorizationDTO|\SDKGenerator\Runtime\Clear $no_valid_authorization;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\Post\Evidence\NotReceivedDTO|\SDKGenerator\Runtime\Clear $not_received;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\Post\Evidence\EvidenceOtherDTO|\SDKGenerator\Runtime\Clear $other;
    public \StripeSDK\Enums\Reason\DisputeEvidenceEnum $reason;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\Post\Evidence\ServiceNotAsDescribed\AsDescribedDTO|\SDKGenerator\Runtime\Clear $service_not_as_described;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reason' => is_string($value) ? $this->reason = \StripeSDK\Enums\Reason\DisputeEvidenceEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
