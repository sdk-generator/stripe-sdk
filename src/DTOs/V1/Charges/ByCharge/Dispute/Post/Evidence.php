<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1;

final class Evidence extends DTO
{
    #[Length(max: 20000)]
    public string $access_activity_log;

    #[Length(max: 5000)]
    public string $billing_address;

    public string $cancellation_policy;

    #[Length(max: 20000)]
    public string $cancellation_policy_disclosure;

    #[Length(max: 20000)]
    public string $cancellation_rebuttal;

    public string $customer_communication;

    #[Length(max: 5000)]
    public string $customer_email_address;

    #[Length(max: 5000)]
    public string $customer_name;

    #[Length(max: 5000)]
    public string $customer_purchase_ip;

    public string $customer_signature;

    public string $duplicate_charge_documentation;

    #[Length(max: 20000)]
    public string $duplicate_charge_explanation;

    #[Length(max: 5000)]
    public string $duplicate_charge_id;

    public string|Option1 $enhanced_evidence;

    #[Length(max: 20000)]
    public string $product_description;

    public string $receipt;

    public string $refund_policy;

    #[Length(max: 20000)]
    public string $refund_policy_disclosure;

    #[Length(max: 20000)]
    public string $refund_refusal_explanation;

    #[Length(max: 5000)]
    public string $service_date;

    public string $service_documentation;

    #[Length(max: 5000)]
    public string $shipping_address;

    #[Length(max: 5000)]
    public string $shipping_carrier;

    #[Length(max: 5000)]
    public string $shipping_date;

    public string $shipping_documentation;

    #[Length(max: 5000)]
    public string $shipping_tracking_number;

    public string $uncategorized_file;

    #[Length(max: 20000)]
    public string $uncategorized_text;
}
