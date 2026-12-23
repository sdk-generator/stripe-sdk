<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTestHelpersCustomersCustomerFundCashBalanceBody extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $reference;
}
