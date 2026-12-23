<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1\VisaCompellingEvidence3;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1\VisaCompellingEvidence3\DisputedTransaction\ShippingAddress;
use \StripeSDK\Enums\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1\VisaCompellingEvidence3\DisputedTransactionMerchandiseOrServices;

final class DisputedTransaction extends DTO
{
    public string $customer_account_id;

    public string $customer_device_fingerprint;

    public string $customer_device_id;

    public string $customer_email_address;

    public string $customer_purchase_ip;

    public DisputedTransactionMerchandiseOrServices $merchandise_or_services;

    public string $product_description;

    public ShippingAddress $shipping_address;
}
