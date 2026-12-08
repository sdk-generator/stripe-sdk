<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Account\Company;

/**
 * verification_specs
 */
final class CompanyVerificationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Tokens\Post\Account\Company\Verification\VerificationDocumentDTO $document;
}
