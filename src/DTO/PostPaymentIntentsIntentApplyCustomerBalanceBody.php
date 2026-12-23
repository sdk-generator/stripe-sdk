<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPaymentIntentsIntentApplyCustomerBalanceBody extends DTO
{
    public int $amount;

    public string $currency;

    public StringMap $expand;
}
