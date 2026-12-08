<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\People\Post;

/**
 * person_verification_specs
 *
 * The person's verification status.
 */
final class PeopleVerificationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\People\Post\Verification\AdditionalDocumentDTO $additional_document;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\People\Post\Verification\VerificationDocumentDTO $document;
}
