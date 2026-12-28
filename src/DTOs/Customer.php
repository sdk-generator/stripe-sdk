<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{IntegerMap, StringMap, Strings};
use \StripeSDK\DTOs\Customer\{Sources, Subscriptions, TaxIds};
use \StripeSDK\DTOs\TestHelpers\TestClock;
use \StripeSDK\Enums\CustomerTaxExempt;

final class Customer extends DTO
{
    public ?Address $address;

    public int $balance;

    #[Length(max: 150)]
    public string $business_name;

    public ?CashBalance $cash_balance;

    #[Required]
    public int $created;

    #[Length(max: 5000), NullableField]
    public ?string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Discriminator('object')]
    public string|BankAccount|Card|Source|null $default_source;

    public ?bool $delinquent;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    public ?Discount $discount;

    #[Length(max: 5000), NullableField]
    public ?string $email;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 150)]
    public string $individual_name;

    public IntegerMap $invoice_credit_balance;

    #[Length(max: 5000), NullableField]
    public ?string $invoice_prefix;

    public InvoiceSettingCustomerSetting $invoice_settings;

    #[Required]
    public bool $livemode;

    public StringMap $metadata;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    public int $next_invoice_sequence;

    #[Wire('object')]
    public const string OBJECT = 'customer';

    #[Length(max: 5000), NullableField]
    public ?string $phone;

    public ?Strings $preferred_locales;

    public ?Shipping $shipping;

    public Sources $sources;

    public Subscriptions $subscriptions;

    public CustomerTax $tax;

    public ?CustomerTaxExempt $tax_exempt;

    public TaxIds $tax_ids;

    public string|TestClock|null $test_clock;
}
