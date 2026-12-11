<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\Treasury\OutboundPayments\ById\ReturnResource;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'returned_details' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Optional hash to set the return code.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundPayments\ById\ReturnResource\Post\ReturnedDetailsDTO $returned_details;
}
