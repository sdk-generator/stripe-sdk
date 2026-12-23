<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\Individual;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\Individual\CardIssuing\UserTermsAcceptance;

final class CardIssuing extends DTO
{
    public UserTermsAcceptance $user_terms_acceptance;
}
