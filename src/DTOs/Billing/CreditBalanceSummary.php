<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Billing;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BillingCreditBalanceSummaryBalances;
use \StripeSDK\DTOs\{Customer, DeletedCustomer};

final class CreditBalanceSummary extends DTO
{
    #[Required]
    public BillingCreditBalanceSummaryBalances $balances;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class), Required]
    public string|Customer|DeletedCustomer $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'billing.credit_balance_summary';
}
