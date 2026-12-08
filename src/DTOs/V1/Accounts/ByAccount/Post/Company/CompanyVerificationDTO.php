<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Company;

/**
 * verification_specs
 */
final class CompanyVerificationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Company\Verification\VerificationDocumentDTO $document;
}
