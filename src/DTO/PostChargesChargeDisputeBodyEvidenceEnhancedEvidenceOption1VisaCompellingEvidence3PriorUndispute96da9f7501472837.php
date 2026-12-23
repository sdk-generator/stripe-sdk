<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostChargesChargeDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3PriorUndispute96da9f7501472837 extends DTO
{
    #[Required, Length(max: 5000)]
    public string $charge;

    public string $customer_account_id;

    public string $customer_device_fingerprint;

    public string $customer_device_id;

    public string $customer_email_address;

    public string $customer_purchase_ip;

    public string $product_description;

    public PostChargesChargeDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3PriorUndispute91ebb45ac94f9d2b $shipping_address;
}
