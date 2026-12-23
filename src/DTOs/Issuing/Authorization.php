<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    IssuingAuthorizationBalanceTransactions, IssuingAuthorizationFraudChallenges, IssuingAuthorizationRequestHistory,
    IssuingAuthorizationTransactions, StringMap
};
use \StripeSDK\DTOs\{
    IssuingAuthorizationAmountDetails, IssuingAuthorizationFleetData, IssuingAuthorizationFuelData,
    IssuingAuthorizationMerchantData, IssuingAuthorizationNetworkData, IssuingAuthorizationPendingRequest,
    IssuingAuthorizationTreasury, IssuingAuthorizationVerificationData
};
use \StripeSDK\Enums\{AuthorizationMethod, CardPresence, Status22};

final class Authorization extends DTO
{
    #[Required]
    public int $amount;

    public ?IssuingAuthorizationAmountDetails $amount_details;

    #[Required]
    public bool $approved;

    #[Required]
    public AuthorizationMethod $authorization_method;

    #[Required]
    public IssuingAuthorizationBalanceTransactions $balance_transactions;

    #[Required]
    public Card $card;

    public ?CardPresence $card_presence;

    public string|Cardholder|null $cardholder;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    public ?IssuingAuthorizationFleetData $fleet;

    public ?IssuingAuthorizationFraudChallenges $fraud_challenges;

    public ?IssuingAuthorizationFuelData $fuel;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public int $merchant_amount;

    #[Required]
    public string $merchant_currency;

    #[Required]
    public IssuingAuthorizationMerchantData $merchant_data;

    #[Required]
    public StringMap $metadata;

    public ?IssuingAuthorizationNetworkData $network_data;

    #[Wire('object')]
    public const string OBJECT = 'issuing.authorization';

    public ?IssuingAuthorizationPendingRequest $pending_request;

    #[Required]
    public IssuingAuthorizationRequestHistory $request_history;

    #[Required]
    public Status22 $status;

    public string|Token|null $token;

    #[Required]
    public IssuingAuthorizationTransactions $transactions;

    public ?IssuingAuthorizationTreasury $treasury;

    #[Required]
    public IssuingAuthorizationVerificationData $verification_data;

    public ?bool $verified_by_fraud_challenge;

    #[Length(max: 5000), NullableField]
    public ?string $wallet;
}
