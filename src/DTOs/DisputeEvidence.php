<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class DisputeEvidence extends DTO
{
    #[Length(max: 150000), NullableField]
    public ?string $access_activity_log;

    #[Length(max: 5000), NullableField]
    public ?string $billing_address;

    public string|File|null $cancellation_policy;

    #[Length(max: 150000), NullableField]
    public ?string $cancellation_policy_disclosure;

    #[Length(max: 150000), NullableField]
    public ?string $cancellation_rebuttal;

    public string|File|null $customer_communication;

    #[Length(max: 5000), NullableField]
    public ?string $customer_email_address;

    #[Length(max: 5000), NullableField]
    public ?string $customer_name;

    #[Length(max: 5000), NullableField]
    public ?string $customer_purchase_ip;

    public string|File|null $customer_signature;

    public string|File|null $duplicate_charge_documentation;

    #[Length(max: 150000), NullableField]
    public ?string $duplicate_charge_explanation;

    #[Length(max: 5000), NullableField]
    public ?string $duplicate_charge_id;

    #[Required]
    public DisputeEnhancedEvidence $enhanced_evidence;

    #[Length(max: 150000), NullableField]
    public ?string $product_description;

    public string|File|null $receipt;

    public string|File|null $refund_policy;

    #[Length(max: 150000), NullableField]
    public ?string $refund_policy_disclosure;

    #[Length(max: 150000), NullableField]
    public ?string $refund_refusal_explanation;

    #[Length(max: 5000), NullableField]
    public ?string $service_date;

    public string|File|null $service_documentation;

    #[Length(max: 5000), NullableField]
    public ?string $shipping_address;

    #[Length(max: 5000), NullableField]
    public ?string $shipping_carrier;

    #[Length(max: 5000), NullableField]
    public ?string $shipping_date;

    public string|File|null $shipping_documentation;

    #[Length(max: 5000), NullableField]
    public ?string $shipping_tracking_number;

    public string|File|null $uncategorized_file;

    #[Length(max: 150000), NullableField]
    public ?string $uncategorized_text;
}
