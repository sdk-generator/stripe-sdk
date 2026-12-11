<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Quotes\ByQuote\Finalize;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * A future timestamp on which the quote will be canceled if in `open` or `draft` status. Measured in seconds since the Unix epoch.
     * Format: unix-time
     */
    public int $expires_at;
}
