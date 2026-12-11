<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Billing\Meters\ById;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'display_name' => [
            'maxLength' => 250,
        ],
    ];

    /**
     * The meter’s name. Not visible to the customer.
     */
    public string $display_name {
        set {
            $this->assigning('display_name', $value);
            $this->display_name = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
