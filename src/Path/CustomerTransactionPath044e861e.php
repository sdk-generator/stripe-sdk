<?php
declare(strict_types=1);

namespace StripeSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class CustomerTransactionPath044e861e extends UriParams
{
    #[Required, Length(max: 5000)]
    public string $customer;

    #[Required]
    public string $transaction;
}
