<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostIssuingCardholdersCardholderBodyIndividualCardIssuingUserTermsAcceptance extends DTO
{
    public int $date;

    public string $ip;

    public string $user_agent;
}
