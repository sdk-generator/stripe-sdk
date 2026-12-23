<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{AuthorizationMethod, FraudDisputabilityLikelihood, WalletProvider};

final class PostTestHelpersIssuingAuthorizationsBody extends DTO
{
    public int $amount;

    public PostTestHelpersIssuingAuthorizationsBodyAmountDetails $amount_details;

    public AuthorizationMethod $authorization_method;

    #[Required, Length(max: 5000)]
    public string $card;

    public string $currency;

    public StringMap $expand;

    public PostTestHelpersIssuingAuthorizationsBodyFleet $fleet;

    public FraudDisputabilityLikelihood $fraud_disputability_likelihood;

    public PostTestHelpersIssuingAuthorizationsBodyFuel $fuel;

    public bool $is_amount_controllable;

    public int $merchant_amount;

    public string $merchant_currency;

    public PostTestHelpersIssuingAuthorizationsBodyMerchantData $merchant_data;

    public PostTestHelpersIssuingAuthorizationsBodyNetworkData $network_data;

    public PostTestHelpersIssuingAuthorizationsBodyRiskAssessment $risk_assessment;

    public PostTestHelpersIssuingAuthorizationsBodyVerificationData $verification_data;

    public WalletProvider $wallet;
}
