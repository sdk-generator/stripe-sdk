<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities\SepaBankTransferPayments;

/**
 * capability_param
 */
final class TransferPaymentsDTO extends \SDKGenerator\Runtime\DTO
{
    public bool $requested;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'requested' => is_bool($value) ? $this->requested = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
