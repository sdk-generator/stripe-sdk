<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class CustomerBalanceResourceCashBalanceTransactionResourceFundedTransactionResourceBankTransferResourceJpBankTransfer extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $sender_bank;

    #[Length(max: 5000), NullableField]
    public ?string $sender_branch;

    #[Length(max: 5000), NullableField]
    public ?string $sender_name;
}
