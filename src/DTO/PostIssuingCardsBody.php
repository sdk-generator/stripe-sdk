<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{ReplacementReason2, Status7, Type37};

final class PostIssuingCardsBody extends DTO
{
    #[Length(max: 5000)]
    public string $cardholder;

    #[Required]
    public string $currency;

    public int $exp_month;

    public int $exp_year;

    public StringMap $expand;

    public string $financial_account;

    public PostIssuingCardsBodyLifecycleControls $lifecycle_controls;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $personalization_design;

    public PostIssuingCardsBodyPin $pin;

    #[Length(max: 5000)]
    public string $replacement_for;

    public ReplacementReason2 $replacement_reason;

    public string $second_line;

    public PostIssuingCardsBodyShipping $shipping;

    public PostIssuingCardsBodySpendingControls $spending_controls;

    public Status7 $status;

    #[Required]
    public Type37 $type;
}
