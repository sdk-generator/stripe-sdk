<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents;

/**
 * signer_param
 */
final class BeneficialOwnershipDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\StringMaxLength500Array $files;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents\ProofOfUltimateBeneficialOwnership\OwnershipSignerDTO $signer;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'files' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength500Array::class, 'string')) !== null ? $this->files = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
