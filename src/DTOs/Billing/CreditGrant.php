<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Billing;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\{
    BillingCreditGrantsResourceAmount, BillingCreditGrantsResourceApplicabilityConfig, Customer, DeletedCustomer
};
use \StripeSDK\DTOs\TestHelpers\TestClock;
use \StripeSDK\Enums\Billing\CreditGrantCategory;

final class CreditGrant extends DTO
{
    #[Required]
    public BillingCreditGrantsResourceAmount $amount;

    #[Required]
    public BillingCreditGrantsResourceApplicabilityConfig $applicability_config;

    #[Required]
    public CreditGrantCategory $category;

    #[Required]
    public int $created;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class), Required]
    public string|Customer|DeletedCustomer $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    public ?int $effective_at;

    public ?int $expires_at;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Wire('object')]
    public const string OBJECT = 'billing.credit_grant';

    public ?int $priority;

    public string|TestClock|null $test_clock;

    #[Required]
    public int $updated;

    public ?int $voided_at;
}
