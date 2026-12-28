<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cards;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\Cards\Post\{LifecycleControls, Pin, Shipping, SpendingControls};
use \StripeSDK\Enums\{CardType, FeedbackOptionStatus};
use \StripeSDK\Enums\V1\Issuing\Cards\PostReplacementReason;

final class Post extends DTO
{
    #[Length(max: 5000)]
    public string $cardholder;

    #[Required]
    public string $currency;

    public int $exp_month;

    public int $exp_year;

    public StringMap $expand;

    public string $financial_account;

    public LifecycleControls $lifecycle_controls;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $personalization_design;

    public Pin $pin;

    #[Length(max: 5000)]
    public string $replacement_for;

    public PostReplacementReason $replacement_reason;

    public string $second_line;

    public Shipping $shipping;

    public SpendingControls $spending_controls;

    public FeedbackOptionStatus $status;

    #[Required]
    public CardType $type;
}
