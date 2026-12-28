<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Documents\ProofOfUltimateBeneficialOwnership;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Signer extends DTO
{
    #[Length(max: 5000)]
    public string $person;
}
