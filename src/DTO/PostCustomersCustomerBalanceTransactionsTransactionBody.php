<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostCustomersCustomerBalanceTransactionsTransactionBody extends DTO
{
    #[Length(max: 350)]
    public string $description;

    public StringMap $expand;

    public string|stdClass $metadata;
}
