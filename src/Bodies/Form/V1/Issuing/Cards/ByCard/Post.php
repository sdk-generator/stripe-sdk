<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Issuing\Cards\ByCard;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'metadata' => 'nested',
        'pin' => 'nested',
        'shipping' => 'nested',
        'spending_controls' => 'nested',
    ];

    protected const array VALIDATION = [
        'personalization_design' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Reason why the `status` of this card is `canceled`.
     */
    public \StripeSDK\Enums\CancellationReason\ByCardEnum $cancellation_reason;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cards\ByCard\Post\ByCardMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    public string $personalization_design {
        set {
            $this->assigning('personalization_design', $value);
            $this->personalization_design = $value;
        }
    }
    /**
     * The desired new PIN for this card.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cards\ByCard\Post\ByCardPinDTO $pin;
    /**
     * Updated shipping information for the card.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cards\ByCard\Post\ByCardShippingDTO $shipping;
    /**
     * Rules that control spending for this card. Refer to our [documentation](https://docs.stripe.com/issuing/controls/spending-controls) for more details.
     */
    public \StripeSDK\DTOs\V1\Issuing\Cards\ByCard\Post\SpendingControlsDTO $spending_controls;
    /**
     * Dictates whether authorizations can be approved on this card. May be blocked from activating cards depending on past-due Cardholder requirements. Defaults to `inactive`. If this card is being canceled because it was lost or stolen, this information should be provided as `cancellation_reason`.
     */
    public \StripeSDK\Enums\Status\IssuingCardEnum $status;
}
