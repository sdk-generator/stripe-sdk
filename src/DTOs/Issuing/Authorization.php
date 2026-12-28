<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    BalanceTransactionArray, IssuingAuthorizationFraudChallengeArray, IssuingAuthorizationRequestArray, StringMap
};
use \StripeSDK\Collections\Issuing\TransactionArray;
use \StripeSDK\DTOs\{
    IssuingAuthorizationAmountDetails, IssuingAuthorizationFleetData, IssuingAuthorizationFuelData,
    IssuingAuthorizationMerchantData, IssuingAuthorizationNetworkData, IssuingAuthorizationPendingRequest,
    IssuingAuthorizationTreasury, IssuingAuthorizationVerificationData
};
use \StripeSDK\Enums\{AuthorizationAuthorizationMethod, AuthorizationCardPresence, AuthorizationStatus};

final class Authorization extends DTO
{
    #[Required]
    public int $amount;

    public ?IssuingAuthorizationAmountDetails $amount_details;

    #[Required]
    public bool $approved;

    #[Required]
    public AuthorizationAuthorizationMethod $authorization_method;

    #[Required]
    public BalanceTransactionArray $balance_transactions;

    #[Required]
    public Card $card;

    public ?AuthorizationCardPresence $card_presence;

    public string|Cardholder|null $cardholder;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    public ?IssuingAuthorizationFleetData $fleet;

    public ?IssuingAuthorizationFraudChallengeArray $fraud_challenges;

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
    public IssuingAuthorizationRequestArray $request_history;

    #[Required]
    public AuthorizationStatus $status;

    public string|Token|null $token;

    #[Required]
    public TransactionArray $transactions;

    public ?IssuingAuthorizationTreasury $treasury;

    #[Required]
    public IssuingAuthorizationVerificationData $verification_data;

    public ?bool $verified_by_fraud_challenge;

    #[Length(max: 5000), NullableField]
    public ?string $wallet;
}
