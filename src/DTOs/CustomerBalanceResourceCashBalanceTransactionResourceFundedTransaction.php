<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CustomerBalanceResourceCashBalanceTransactionResourceFundedTransaction extends DTO
{
    #[Required]
    public CustomerBalanceResourceCashBalanceTransactionResourceFundedTransactionResourceBankTransfer $bank_transfer;
}
