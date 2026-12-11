<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence;

/**
 * mastercard_compliance
 */
final class MastercardComplianceDTO extends \SDKGenerator\Runtime\DTO
{
    public bool $fee_acknowledged;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fee_acknowledged' => is_bool($value) ? $this->fee_acknowledged = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
