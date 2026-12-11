<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\ById\Post\Documents;

/**
 * documents_param
 */
final class OwnershipVerificationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\StringMaxLength500Array $files;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'files' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength500Array::class, 'string')) !== null ? $this->files = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
