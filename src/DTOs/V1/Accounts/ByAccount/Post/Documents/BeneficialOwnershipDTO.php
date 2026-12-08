<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents;

/**
 * signer_param
 */
final class BeneficialOwnershipDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\BankAccountDTO4Variant1\Documents\BankAccountOwnershipVerification\VerificationFilesCollection $files;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents\ProofOfUltimateBeneficialOwnership\OwnershipSignerDTO $signer;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'files' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->files = new \StripeSDK\Collections\BankAccountDTO4Variant1\Documents\BankAccountOwnershipVerification\VerificationFilesCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
