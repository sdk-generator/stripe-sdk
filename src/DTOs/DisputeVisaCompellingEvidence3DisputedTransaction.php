<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\DisputeVisaCompellingEvidence3DisputedTransactionMerchandiseOrServices;

final class DisputeVisaCompellingEvidence3DisputedTransaction extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $customer_account_id;

    #[Length(max: 5000), NullableField]
    public ?string $customer_device_fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $customer_device_id;

    #[Length(max: 5000), NullableField]
    public ?string $customer_email_address;

    #[Length(max: 5000), NullableField]
    public ?string $customer_purchase_ip;

    public ?DisputeVisaCompellingEvidence3DisputedTransactionMerchandiseOrServices $merchandise_or_services;

    #[Length(max: 150000), NullableField]
    public ?string $product_description;

    public ?DisputeTransactionShippingAddress $shipping_address;
}
