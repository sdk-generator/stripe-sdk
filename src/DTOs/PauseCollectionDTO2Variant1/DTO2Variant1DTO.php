<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\PauseCollectionDTO2Variant1;

/**
 * pause_collection_param
 */
final class DTO2Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'behavior',
    ];

    public \StripeSDK\Enums\PauseCollectionDTO2Variant1\PauseCollectionDTO2Variant1BehaviorEnum $behavior;
    /**
     * Format: unix-time
     */
    public int $resumes_at;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'behavior' => is_string($value) ? $this->behavior = \StripeSDK\Enums\PauseCollectionDTO2Variant1\PauseCollectionDTO2Variant1BehaviorEnum::from($value) : parent::assignMember($name, $value),
            'resumes_at' => is_int($value) ? $this->resumes_at = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
