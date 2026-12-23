<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostForwardingRequestsBodyReplacements, StringMap};

final class PostForwardingRequestsBody extends DTO
{
    public StringMap $expand;

    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $payment_method;

    #[Required]
    public PostForwardingRequestsBodyReplacements $replacements;

    public PostForwardingRequestsBodyRequest $request;

    #[Required, Length(max: 5000)]
    public string $url;
}
