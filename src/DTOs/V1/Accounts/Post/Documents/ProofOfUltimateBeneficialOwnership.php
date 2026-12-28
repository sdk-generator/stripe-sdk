<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Accounts\Post\Documents\ProofOfUltimateBeneficialOwnership\Signer;

final class ProofOfUltimateBeneficialOwnership extends DTO
{
    public StringMap $files;

    public Signer $signer;
}
