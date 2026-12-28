<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\ThreeDSecure\NetworkOptions;
use \StripeSDK\Enums\{
    PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceThreeDSecureVersion,
    ThreeDSecureDetailsElectronicCommerceIndicator
};
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1\ThreeDSecureAresTransStatus;

final class ThreeDSecure extends DTO
{
    public ThreeDSecureAresTransStatus $ares_trans_status;

    #[Length(max: 5000)]
    public string $cryptogram;

    public ThreeDSecureDetailsElectronicCommerceIndicator $electronic_commerce_indicator;

    public NetworkOptions $network_options;

    #[Length(max: 2)]
    public string $requestor_challenge_indicator;

    #[Length(max: 5000)]
    public string $transaction_id;

    public PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceThreeDSecureVersion $version;
}
