<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class CustomerBalanceResourceCashBalanceTransactionResourceFundedTransactionResourceBankTransferResourceEuBankTransfer extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $bic;

    #[Length(max: 5000), NullableField]
    public ?string $iban_last4;

    #[Length(max: 5000), NullableField]
    public ?string $sender_name;
}
