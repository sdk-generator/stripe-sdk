<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Individual;

/**
 * person_verification_specs
 */
final class IndividualVerificationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\Post\Individual\Verification\AdditionalDocumentDTO $additional_document;
    public \StripeSDK\DTOs\V1\Accounts\Post\Individual\Verification\VerificationDocumentDTO $document;
}
