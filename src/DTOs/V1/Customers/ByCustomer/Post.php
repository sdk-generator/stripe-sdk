<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Post\{CashBalance, InvoiceSettings, Tax};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Post\Address\Option1;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Post\BankAccount\Option1 as BankAccountOption1;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Post\Card\Option1 as CardOption1;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Post\Shipping\Option1 as ShippingOption1;
use \StripeSDK\Enums\V1\Customers\ByCustomer\PostTaxExempt;

final class Post extends DTO
{
    public string|Option1 $address;

    public int $balance;

    public string|BankAccountOption1 $bank_account;

    public string $business_name;

    public string|CardOption1 $card;

    public CashBalance $cash_balance;

    #[Length(max: 500)]
    public string $default_alipay_account;

    #[Length(max: 500)]
    public string $default_bank_account;

    #[Length(max: 500)]
    public string $default_card;

    #[Length(max: 500)]
    public string $default_source;

    #[Length(max: 5000)]
    public string $description;

    #[Length(max: 512)]
    public string $email;

    public StringMap $expand;

    public string $individual_name;

    #[Length(max: 5000)]
    public string $invoice_prefix;

    public InvoiceSettings $invoice_settings;

    public string|stdClass $metadata;

    #[Length(max: 256)]
    public string $name;

    public int $next_invoice_sequence;

    #[Length(max: 20)]
    public string $phone;

    public StringMap $preferred_locales;

    public string|ShippingOption1 $shipping;

    #[Length(max: 5000)]
    public string $source;

    public Tax $tax;

    public PostTaxExempt $tax_exempt;
}
