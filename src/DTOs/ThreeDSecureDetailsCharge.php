<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    ThreeDSecureDetailsChargeAuthenticationFlow, ThreeDSecureDetailsChargeElectronicCommerceIndicator,
    ThreeDSecureDetailsChargeExemptionIndicator, ThreeDSecureDetailsChargeResult, ThreeDSecureDetailsChargeResultReason,
    ThreeDSecureDetailsChargeVersion
};

final class ThreeDSecureDetailsCharge extends DTO
{
    public ?ThreeDSecureDetailsChargeAuthenticationFlow $authentication_flow;

    public ?ThreeDSecureDetailsChargeElectronicCommerceIndicator $electronic_commerce_indicator;

    public ?ThreeDSecureDetailsChargeExemptionIndicator $exemption_indicator;

    public bool $exemption_indicator_applied;

    public ?ThreeDSecureDetailsChargeResult $result;

    public ?ThreeDSecureDetailsChargeResultReason $result_reason;

    #[Length(max: 5000), NullableField]
    public ?string $transaction_id;

    public ?ThreeDSecureDetailsChargeVersion $version;
}
