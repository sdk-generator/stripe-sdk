<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostDisputesDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3PriorUndisputedTransactionsItem extends DTO
{
    #[Required, Length(max: 5000)]
    public string $charge;

    public string $customer_account_id;

    public string $customer_device_fingerprint;

    public string $customer_device_id;

    public string $customer_email_address;

    public string $customer_purchase_ip;

    public string $product_description;

    public PostDisputesDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3PriorUndisputedTran3353a13a31a5596a $shipping_address;
}
