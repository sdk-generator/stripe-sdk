<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\ApplicationFees\ById\Refund;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'directive' => [
            'maxLength' => 5000,
        ],
    ];

    public int $amount;
    public string $directive {
        set {
            $this->assigning('directive', $value);
            $this->directive = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
