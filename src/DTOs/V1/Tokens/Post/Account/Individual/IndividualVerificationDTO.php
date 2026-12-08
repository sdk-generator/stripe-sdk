<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Account\Individual;

/**
 * person_verification_specs
 */
final class IndividualVerificationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Tokens\Post\Account\Individual\Verification\AdditionalDocumentDTO $additional_document;
    public \StripeSDK\DTOs\V1\Tokens\Post\Account\Individual\Verification\VerificationDocumentDTO $document;
}
