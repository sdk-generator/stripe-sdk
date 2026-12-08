<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\Post\Individual;

/**
 * person_verification_param
 */
final class IndividualVerificationDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Issuing\Cardholders\Post\Individual\Verification\VerificationDocumentDTO $document;
}
