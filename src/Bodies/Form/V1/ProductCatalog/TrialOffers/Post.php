<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\ProductCatalog\TrialOffers;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'duration' => 'nested',
        'end_behavior' => 'nested',
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'duration',
        'end_behavior',
        'price',
    ];

    protected const array VALIDATION = [
        'nickname' => [
            'maxLength' => 255,
        ],
        'price' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Whether the trial offer can be used for new subscriptions. Defaults to true.
     */
    public bool $active;
    /**
     * Duration of one service period of the trial.
     */
    public \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post\TrialOffersDurationDTO $duration;
    /**
     * Define behavior that occurs at the end of the trial.
     */
    public \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post\EndBehaviorDTO $end_behavior;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * A brief description of the trial offer, hidden from customers.
     */
    public string $nickname {
        set {
            $this->assigning('nickname', $value);
            $this->nickname = $value;
        }
    }
    /**
     * Price configuration during the trial period (amount, billing scheme, etc).
     */
    public string $price {
        set {
            $this->assigning('price', $value);
            $this->price = $value;
        }
    }
}
