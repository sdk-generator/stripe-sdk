<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\{
    AmountDetails, Fleet, Fuel, MerchantData, NetworkData, RiskAssessment, VerificationData
};
use \StripeSDK\Enums\{AuthorizationAuthorizationMethod, TransactionWallet};
use \StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\PostFraudDisputabilityLikelihood;

final class Post extends DTO
{
    public int $amount;

    public AmountDetails $amount_details;

    public AuthorizationAuthorizationMethod $authorization_method;

    #[Required, Length(max: 5000)]
    public string $card;

    public string $currency;

    public StringMap $expand;

    public Fleet $fleet;

    public PostFraudDisputabilityLikelihood $fraud_disputability_likelihood;

    public Fuel $fuel;

    public bool $is_amount_controllable;

    public int $merchant_amount;

    public string $merchant_currency;

    public MerchantData $merchant_data;

    public NetworkData $network_data;

    public RiskAssessment $risk_assessment;

    public VerificationData $verification_data;

    public TransactionWallet $wallet;
}
