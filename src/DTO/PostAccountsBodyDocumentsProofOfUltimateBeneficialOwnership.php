<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostAccountsBodyDocumentsProofOfUltimateBeneficialOwnership extends DTO
{
    public StringMap $files;

    public PostAccountsBodyDocumentsProofOfUltimateBeneficialOwnershipSigner $signer;
}
