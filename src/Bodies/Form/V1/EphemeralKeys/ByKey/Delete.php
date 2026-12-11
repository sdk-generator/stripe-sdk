<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\EphemeralKeys\ByKey;

final class Delete extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
