<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    ThreeDSecureDetailsAuthenticationFlow, ThreeDSecureDetailsElectronicCommerceIndicator, ThreeDSecureDetailsResult,
    ThreeDSecureDetailsResultReason, ThreeDSecureDetailsVersion
};

final class ThreeDSecureDetails extends DTO
{
    public ?ThreeDSecureDetailsAuthenticationFlow $authentication_flow;

    public ?ThreeDSecureDetailsElectronicCommerceIndicator $electronic_commerce_indicator;

    public ?ThreeDSecureDetailsResult $result;

    public ?ThreeDSecureDetailsResultReason $result_reason;

    #[Length(max: 5000), NullableField]
    public ?string $transaction_id;

    public ?ThreeDSecureDetailsVersion $version;
}
