<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class IssuingCardholderCardIssuing extends DTO
{
    public ?IssuingCardholderUserTermsAcceptance $user_terms_acceptance;
}
