<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person;

/**
 * person_verification_specs
 */
final class PersonVerificationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Tokens\Post\Person\Verification\AdditionalDocumentDTO $additional_document;
    public \StripeSDK\DTOs\V1\Tokens\Post\Person\Verification\VerificationDocumentDTO $document;
}
