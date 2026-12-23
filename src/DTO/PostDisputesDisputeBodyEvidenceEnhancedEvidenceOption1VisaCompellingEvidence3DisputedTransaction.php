<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\MerchandiseOrServices;

final class PostDisputesDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3DisputedTransaction extends DTO
{
    public string $customer_account_id;

    public string $customer_device_fingerprint;

    public string $customer_device_id;

    public string $customer_email_address;

    public string $customer_purchase_ip;

    public MerchandiseOrServices $merchandise_or_services;

    public string $product_description;

    public PostDisputesDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3DisputedTransactionShippingAddress $shipping_address;
}
