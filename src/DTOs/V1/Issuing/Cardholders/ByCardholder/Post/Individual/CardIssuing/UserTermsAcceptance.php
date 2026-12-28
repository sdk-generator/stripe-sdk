<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\Individual\CardIssuing;

use \SDKRuntime\Models\DTO;

final class UserTermsAcceptance extends DTO
{
    public int $date;

    public string $ip;

    public string $user_agent;
}
