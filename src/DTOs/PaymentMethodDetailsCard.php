<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodDetailsCardRegulatedStatus;

final class PaymentMethodDetailsCard extends DTO
{
    public ?int $amount_authorized;

    #[Length(max: 5000), NullableField]
    public ?string $authorization_code;

    #[Length(max: 5000), NullableField]
    public ?string $brand;

    public int $capture_before;

    public ?PaymentMethodDetailsCardChecks $checks;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Length(max: 5000), NullableField]
    public ?string $electronic_commerce_indicator;

    #[Required]
    public int $exp_month;

    #[Required]
    public int $exp_year;

    public PaymentFlowsPrivatePaymentMethodsCardDetailsApiResourceEnterpriseFeaturesExtendedAuthorizationEx285899a76aeb9762 $extended_authorization;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $funding;

    public PaymentFlowsPrivatePaymentMethodsCardDetailsApiResourceEnterpriseFeaturesIncrementalAuthorizatioa6add8e87491c37d $incremental_authorization;

    public ?PaymentMethodDetailsCardInstallments $installments;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    public string|Mandate|null $mandate;

    public PaymentFlowsPrivatePaymentMethodsCardDetailsApiResourceMulticapture $multicapture;

    #[Length(max: 5000), NullableField]
    public ?string $network;

    public ?PaymentMethodDetailsCardNetworkToken $network_token;

    #[Length(max: 5000), NullableField]
    public ?string $network_transaction_id;

    public PaymentFlowsPrivatePaymentMethodsCardDetailsApiResourceEnterpriseFeaturesOvercaptureOvercapture $overcapture;

    public ?PaymentMethodDetailsCardRegulatedStatus $regulated_status;

    public ?ThreeDSecureDetailsCharge $three_d_secure;

    #[Length(max: 22), NullableField]
    public ?string $transaction_link_id;

    public ?PaymentMethodDetailsCardWallet $wallet;
}
