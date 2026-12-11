<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FinancialConnections\Sessions\Post;

/**
 * manual_entry_params
 *
 * Customize manual entry behavior
 */
final class ManualEntryDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\Mode\ManualEntryEnum $mode;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'mode' => is_string($value) ? $this->mode = \StripeSDK\Enums\Mode\ManualEntryEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
