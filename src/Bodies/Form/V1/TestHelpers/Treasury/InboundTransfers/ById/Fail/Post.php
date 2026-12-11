<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\Treasury\InboundTransfers\ById\Fail;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'failure_details' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Details about a failed InboundTransfer.
     */
    public \StripeSDK\DTOs\V1\TestHelpers\Treasury\InboundTransfers\ById\Fail\Post\FailureDetailsDTO $failure_details;
}
