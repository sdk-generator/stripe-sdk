<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post;

/**
 * person_verification_specs
 *
 * The person's verification status.
 */
final class ByPersonVerificationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Verification\AdditionalDocumentDTO $additional_document;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Verification\VerificationDocumentDTO $document;
}
