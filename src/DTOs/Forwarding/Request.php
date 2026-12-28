<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Forwarding;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\Forwarding\Request\Replacements;
use \StripeSDK\DTOs\{ForwardedRequestContext, ForwardedRequestDetails, ForwardedResponseDetails};

final class Request extends DTO
{
    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'forwarding.request';

    #[Required, Length(max: 5000)]
    public string $payment_method;

    #[Required]
    public Replacements $replacements;

    public ?ForwardedRequestContext $request_context;

    public ?ForwardedRequestDetails $request_details;

    public ?ForwardedResponseDetails $response_details;

    #[Length(max: 5000), NullableField]
    public ?string $url;
}
