<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post;

/**
 * verifone_v660p
 *
 * An object containing device type specific settings for Verifone V660p readers.
 */
final class VerifoneV660pDTO extends \SDKGenerator\Runtime\DTO
{
    public string|\SDKGenerator\Runtime\Clear $splashscreen;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'splashscreen' => $value === '' ? $this->splashscreen = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->splashscreen = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
