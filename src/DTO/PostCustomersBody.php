<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostCustomersBodyTaxIdData, StringMap};
use \StripeSDK\Enums\TaxExempt2;

final class PostCustomersBody extends DTO
{
    public string|PostCustomersBodyAddressOption1 $address;

    public int $balance;

    public string $business_name;

    public PostCustomersBodyCashBalance $cash_balance;

    #[Length(max: 5000)]
    public string $description;

    #[Length(max: 512)]
    public string $email;

    public StringMap $expand;

    public string $individual_name;

    #[Length(max: 5000)]
    public string $invoice_prefix;

    public PostCustomersBodyInvoiceSettings $invoice_settings;

    public string|stdClass $metadata;

    #[Length(max: 256)]
    public string $name;

    public int $next_invoice_sequence;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Length(max: 20)]
    public string $phone;

    public StringMap $preferred_locales;

    public string|PostCustomersBodyShippingOption1 $shipping;

    #[Length(max: 5000)]
    public string $source;

    public PostCustomersBodyTax $tax;

    public TaxExempt2 $tax_exempt;

    public PostCustomersBodyTaxIdData $tax_id_data;

    #[Length(max: 5000)]
    public string $test_clock;
}
