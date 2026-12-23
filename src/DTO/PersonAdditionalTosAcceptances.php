<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PersonAdditionalTosAcceptances extends DTO
{
    public ?PersonAdditionalTosAcceptance $account;
}
