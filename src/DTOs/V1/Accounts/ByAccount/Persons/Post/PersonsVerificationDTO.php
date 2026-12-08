<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Post;

/**
 * person_verification_specs
 *
 * The person's verification status.
 */
final class PersonsVerificationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Post\Verification\AdditionalDocumentDTO $additional_document;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Post\Verification\VerificationDocumentDTO $document;
}
