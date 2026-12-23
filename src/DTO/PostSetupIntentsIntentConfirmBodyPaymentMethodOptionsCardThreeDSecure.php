<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AresTransStatus2, ElectronicCommerceIndicator2, Version};

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsCardThreeDSecure extends DTO
{
    public AresTransStatus2 $ares_trans_status;

    #[Length(max: 5000)]
    public string $cryptogram;

    public ElectronicCommerceIndicator2 $electronic_commerce_indicator;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsCardThreeDSecureNetworkOptions $network_options;

    #[Length(max: 2)]
    public string $requestor_challenge_indicator;

    #[Length(max: 5000)]
    public string $transaction_id;

    public Version $version;
}
