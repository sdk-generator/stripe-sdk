<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1\VisaCompellingEvidence3\PriorUndisputedTransactions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1\VisaCompellingEvidence3\PriorUndisputedTransactions\Item\ShippingAddress;

final class Item extends DTO
{
    #[Required, Length(max: 5000)]
    public string $charge;

    public string $customer_account_id;

    public string $customer_device_fingerprint;

    public string $customer_device_id;

    public string $customer_email_address;

    public string $customer_purchase_ip;

    public string $product_description;

    public ShippingAddress $shipping_address;
}
