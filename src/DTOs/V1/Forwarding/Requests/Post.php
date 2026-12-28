<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Forwarding\Requests;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Forwarding\Requests\Post\Replacements;
use \StripeSDK\DTOs\V1\Forwarding\Requests\Post\Request;

final class Post extends DTO
{
    public StringMap $expand;

    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $payment_method;

    #[Required]
    public Replacements $replacements;

    public Request $request;

    #[Required, Length(max: 5000)]
    public string $url;
}
