<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post;

/**
 * evidence_param
 *
 * Evidence provided for the dispute.
 */
final class ByDisputeEvidenceDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\EvidenceCanceledDTO $canceled;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\EvidenceDuplicateDTO $duplicate;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\EvidenceFraudulentDTO $fraudulent;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\AsDescribedDTO $merchandise_not_as_described;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\ValidAuthorizationDTO $no_valid_authorization;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\NotReceivedDTO $not_received;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\EvidenceOtherDTO $other;
    public \StripeSDK\Enums\V1\Issuing\Disputes\ByDispute\Post\Evidence\EvidenceReasonEnum $reason;
    public \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\AnyOfServiceNotAsDescribed\AsDescribedDTO $service_not_as_described;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'reason' => is_string($value) ? $this->reason = \StripeSDK\Enums\V1\Issuing\Disputes\ByDispute\Post\Evidence\EvidenceReasonEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
