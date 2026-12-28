<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerBalanceResourceCashBalanceTransactionResourceTransferredToBalance extends DTO
{
    #[Required]
    public string|BalanceTransaction $balance_transaction;
}
