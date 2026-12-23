<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    AuthenticationFlow, ElectronicCommerceIndicator2, ExemptionIndicator, Result3, ResultReason, Version
};

final class ThreeDSecureDetailsCharge extends DTO
{
    public ?AuthenticationFlow $authentication_flow;

    public ?ElectronicCommerceIndicator2 $electronic_commerce_indicator;

    public ?ExemptionIndicator $exemption_indicator;

    public bool $exemption_indicator_applied;

    public ?Result3 $result;

    public ?ResultReason $result_reason;

    #[Length(max: 5000), NullableField]
    public ?string $transaction_id;

    public ?Version $version;
}
