<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostCustomersBodyCashBalance extends DTO
{
    public PostCustomersBodyCashBalanceSettings $settings;
}
