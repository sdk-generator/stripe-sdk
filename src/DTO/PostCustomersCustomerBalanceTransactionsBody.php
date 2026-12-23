<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostCustomersCustomerBalanceTransactionsBody extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Length(max: 350)]
    public string $description;

    public StringMap $expand;

    public string|stdClass $metadata;
}
