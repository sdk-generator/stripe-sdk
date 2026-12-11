<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Issuing\Cards;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'lifecycle_controls' => 'nested',
        'metadata' => 'deepObject',
        'pin' => 'nested',
        'second_line' => 'nested',
        'shipping' => 'nested',
        'spending_controls' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'currency',
        'type',
    ];

    protected const array VALIDATION = [
        'cardholder' => [
            'maxLength' => 5000,
        ],
        'personalization_design' => [
            'maxLength' => 5000,
        ],
        'replacement_for' => [
            'maxLength' => 5000,
        ],
        'second_line' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The [Cardholder](https://docs.stripe.com/api#issuing_cardholder_object) object with which the card will be associated.
     */
    public string $cardholder {
        set {
            $this->assigning('cardholder', $value);
            $this->cardholder = $value;
        }
    }
    /**
     * The currency for the card.
     */
    public string $currency;
    /**
     * The desired expiration month (1-12) for this card if [specifying a custom expiration date](/issuing/cards/virtual/issue-cards?testing-method=with-code#exp-dates).
     */
    public int $exp_month;
    /**
     * The desired 4-digit expiration year for this card if [specifying a custom expiration date](/issuing/cards/virtual/issue-cards?testing-method=with-code#exp-dates).
     */
    public int $exp_year;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The new financial account ID the card will be associated with. This field allows a card to be reassigned to a different financial account.
     */
    public string $financial_account;
    /**
     * Rules that control the lifecycle of this card, such as automatic cancellation. Refer to our [documentation](/issuing/controls/lifecycle-controls) for more details.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cards\Post\LifecycleControlsDTO $lifecycle_controls;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cards\Post\CardsMetadataMap $metadata;
    /**
     * The personalization design object belonging to this card.
     */
    public string $personalization_design {
        set {
            $this->assigning('personalization_design', $value);
            $this->personalization_design = $value;
        }
    }
    /**
     * The desired PIN for this card.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cards\Post\CardsPinDTO $pin;
    /**
     * The card this is meant to be a replacement for (if any).
     */
    public string $replacement_for {
        set {
            $this->assigning('replacement_for', $value);
            $this->replacement_for = $value;
        }
    }
    /**
     * If `replacement_for` is specified, this should indicate why that card is being replaced.
     */
    public \StripeSDK\Enums\ReplacementReason\IssuingCardsEnum $replacement_reason;
    /**
     * The second line to print on the card. Max length: 24 characters.
     */
    public string|\SDKGenerator\Runtime\Clear $second_line {
        set {
            $this->assigning('second_line', $value);
            $this->second_line = $value;
        }
    }
    /**
     * The address where the card will be shipped.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cards\Post\CardsShippingDTO $shipping;
    /**
     * Rules that control spending for this card. Refer to our [documentation](https://docs.stripe.com/issuing/controls/spending-controls) for more details.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cards\Post\SpendingControlsDTO $spending_controls;
    /**
     * Whether authorizations can be approved on this card. May be blocked from activating cards depending on past-due Cardholder requirements. Defaults to `inactive`.
     */
    public \StripeSDK\Enums\Status\FeedbackOptionEnum $status;
    /**
     * The type of card to issue. Possible values are `physical` or `virtual`.
     */
    public \StripeSDK\Enums\Type\IssuingCardEnum $type;
}
