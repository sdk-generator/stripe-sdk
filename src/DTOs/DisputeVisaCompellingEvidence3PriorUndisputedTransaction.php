<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class DisputeVisaCompellingEvidence3PriorUndisputedTransaction extends DTO
{
    #[Required, Length(max: 5000)]
    public string $charge;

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

    #[Length(max: 150000), NullableField]
    public ?string $product_description;

    public ?DisputeTransactionShippingAddress $shipping_address;
}
