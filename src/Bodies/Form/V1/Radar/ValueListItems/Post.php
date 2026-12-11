<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Radar\ValueListItems;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'value',
        'value_list',
    ];

    protected const array VALIDATION = [
        'value' => [
            'maxLength' => 800,
        ],
        'value_list' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The value of the item (whose type must match the type of the parent value list).
     */
    public string $value {
        set {
            $this->assigning('value', $value);
            $this->value = $value;
        }
    }
    /**
     * The identifier of the value list which the created item will be added to.
     */
    public string $value_list {
        set {
            $this->assigning('value_list', $value);
            $this->value_list = $value;
        }
    }
}
