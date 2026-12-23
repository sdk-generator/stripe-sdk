<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CustomerCashBalanceTransactionType;

final class CustomerCashBalanceTransaction extends DTO
{
    public CustomerBalanceResourceCashBalanceTransactionResourceAdjustedForOverdraft $adjusted_for_overdraft;

    public CustomerBalanceResourceCashBalanceTransactionResourceAppliedToPaymentTransaction $applied_to_payment;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $currency;

    #[Required]
    public string|Customer $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Required]
    public int $ending_balance;

    public CustomerBalanceResourceCashBalanceTransactionResourceFundedTransaction $funded;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public int $net_amount;

    #[Wire('object')]
    public const string OBJECT = 'customer_cash_balance_transaction';

    public CustomerBalanceResourceCashBalanceTransactionResourceRefundedFromPaymentTransaction $refunded_from_payment;

    public CustomerBalanceResourceCashBalanceTransactionResourceTransferredToBalance $transferred_to_balance;

    #[Required]
    public CustomerCashBalanceTransactionType $type;

    public CustomerBalanceResourceCashBalanceTransactionResourceUnappliedFromPaymentTransaction $unapplied_from_payment;
}
