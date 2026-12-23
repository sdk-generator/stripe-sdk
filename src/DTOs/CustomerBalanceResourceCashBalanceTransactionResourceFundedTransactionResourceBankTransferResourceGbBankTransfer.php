<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class CustomerBalanceResourceCashBalanceTransactionResourceFundedTransactionResourceBankTransferResourceGbBankTransfer extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $account_number_last4;

    #[Length(max: 5000), NullableField]
    public ?string $sender_name;

    #[Length(max: 5000), NullableField]
    public ?string $sort_code;
}
