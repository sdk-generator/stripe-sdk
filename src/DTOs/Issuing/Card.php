<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\{
    IssuingCardAuthorizationControls, IssuingCardFraudWarning, IssuingCardLifecycleControls, IssuingCardShipping,
    IssuingCardWallets
};
use \StripeSDK\Enums\Issuing\{CardCancellationReason, CardReplacementReason, CardStatus, CardType};

final class Card extends DTO
{
    #[Required, Length(max: 5000)]
    public string $brand;

    public ?CardCancellationReason $cancellation_reason;

    #[Required]
    public Cardholder $cardholder;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $cvc;

    #[Required]
    public int $exp_month;

    #[Required]
    public int $exp_year;

    #[Length(max: 5000), NullableField]
    public ?string $financial_account;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required, Length(max: 5000)]
    public string $last4;

    public ?IssuingCardFraudWarning $latest_fraud_warning;

    public ?IssuingCardLifecycleControls $lifecycle_controls;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $number;

    #[Wire('object')]
    public const string OBJECT = 'issuing.card';

    public string|PersonalizationDesign|null $personalization_design;

    public string|Card|null $replaced_by;

    public string|Card|null $replacement_for;

    public ?CardReplacementReason $replacement_reason;

    #[Length(max: 5000), NullableField]
    public ?string $second_line;

    public ?IssuingCardShipping $shipping;

    #[Required]
    public IssuingCardAuthorizationControls $spending_controls;

    #[Required]
    public CardStatus $status;

    #[Required]
    public CardType $type;

    public ?IssuingCardWallets $wallets;
}
