<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostForwardingRequestsBodyRequestHeaders;

final class PostForwardingRequestsBodyRequest extends DTO
{
    #[Length(max: 5000)]
    public string $body;

    public PostForwardingRequestsBodyRequestHeaders $headers;
}
