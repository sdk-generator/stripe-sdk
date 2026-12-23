<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\MerchandiseOrServices;

final class PostChargesChargeDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3DisputedTransaction extends DTO
{
    public string $customer_account_id;

    public string $customer_device_fingerprint;

    public string $customer_device_id;

    public string $customer_email_address;

    public string $customer_purchase_ip;

    public MerchandiseOrServices $merchandise_or_services;

    public string $product_description;

    public PostChargesChargeDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3DisputedTransa99f79f2f00ee4c50 $shipping_address;
}
