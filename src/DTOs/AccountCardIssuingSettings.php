<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class AccountCardIssuingSettings extends DTO
{
    public CardIssuingAccountTermsOfService $tos_acceptance;
}
