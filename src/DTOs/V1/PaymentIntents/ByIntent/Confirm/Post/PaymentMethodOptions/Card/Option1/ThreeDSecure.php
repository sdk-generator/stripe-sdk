<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1\ThreeDSecure\NetworkOptions;
use \StripeSDK\Enums\{AresTransStatus2, ElectronicCommerceIndicator2, ExemptionIndicator, Version};

final class ThreeDSecure extends DTO
{
    public AresTransStatus2 $ares_trans_status;

    #[Required, Length(max: 5000)]
    public string $cryptogram;

    public ElectronicCommerceIndicator2 $electronic_commerce_indicator;

    public ExemptionIndicator $exemption_indicator;

    public NetworkOptions $network_options;

    #[Length(max: 2)]
    public string $requestor_challenge_indicator;

    #[Required, Length(max: 5000)]
    public string $transaction_id;

    #[Required]
    public Version $version;
}
