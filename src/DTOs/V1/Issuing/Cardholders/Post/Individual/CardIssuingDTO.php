<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\Post\Individual;

/**
 * card_issuing_param
 */
final class CardIssuingDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Issuing\Cardholders\Post\Individual\CardIssuing\TermsAcceptanceDTO $user_terms_acceptance;
}
