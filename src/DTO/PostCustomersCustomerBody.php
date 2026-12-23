<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\TaxExempt2;

final class PostCustomersCustomerBody extends DTO
{
    public string|PostCustomersCustomerBodyAddressOption1 $address;

    public int $balance;

    public string|PostCustomersCustomerBodyBankAccountOption1 $bank_account;

    public string $business_name;

    public string|PostCustomersCustomerBodyCardOption1 $card;

    public PostCustomersCustomerBodyCashBalance $cash_balance;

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

    public PostCustomersCustomerBodyInvoiceSettings $invoice_settings;

    public string|stdClass $metadata;

    #[Length(max: 256)]
    public string $name;

    public int $next_invoice_sequence;

    #[Length(max: 20)]
    public string $phone;

    public StringMap $preferred_locales;

    public string|PostCustomersCustomerBodyShippingOption1 $shipping;

    #[Length(max: 5000)]
    public string $source;

    public PostCustomersCustomerBodyTax $tax;

    public TaxExempt2 $tax_exempt;
}
