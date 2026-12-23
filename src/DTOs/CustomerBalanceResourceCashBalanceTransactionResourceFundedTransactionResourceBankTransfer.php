<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CustomerBalanceResourceCashBalanceTransactionResourceFundedTransactionResourceBankTransferType;

final class CustomerBalanceResourceCashBalanceTransactionResourceFundedTransactionResourceBankTransfer extends DTO
{
    public CustomerBalanceResourceCashBalanceTransactionResourceFundedTransactionResourceBankTransferResourceEuBankTransfer $eu_bank_transfer;

    public CustomerBalanceResourceCashBalanceTransactionResourceFundedTransactionResourceBankTransferResourceGbBankTransfer $gb_bank_transfer;

    public CustomerBalanceResourceCashBalanceTransactionResourceFundedTransactionResourceBankTransferResourceJpBankTransfer $jp_bank_transfer;

    #[Length(max: 5000), NullableField]
    public ?string $reference;

    #[Required]
    public CustomerBalanceResourceCashBalanceTransactionResourceFundedTransactionResourceBankTransferType $type;

    public CustomerBalanceResourceCashBalanceTransactionResourceFundedTransactionResourceBankTransferResourceUsBankTransfer $us_bank_transfer;
}
