<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FinancialConnections\Transactions\Get\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TransactionRefresh extends DTO
{
    #[Required, Length(max: 5000)]
    public string $after;
}
