<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\CardIssuing\TosAcceptance;

final class CardIssuing extends DTO
{
    public TosAcceptance $tos_acceptance;
}
