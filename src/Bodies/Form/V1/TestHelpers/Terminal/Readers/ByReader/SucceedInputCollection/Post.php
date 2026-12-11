<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\Terminal\Readers\ByReader\SucceedInputCollection;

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
     * This parameter defines the skip behavior for input collection.
     */
    public \StripeSDK\Enums\SkipNonRequiredInputsEnum $skip_non_required_inputs;
}
