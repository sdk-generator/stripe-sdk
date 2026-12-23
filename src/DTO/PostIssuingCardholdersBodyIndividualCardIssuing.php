<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostIssuingCardholdersBodyIndividualCardIssuing extends DTO
{
    public PostIssuingCardholdersBodyIndividualCardIssuingUserTermsAcceptance $user_terms_acceptance;
}
