<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Forwarding\Requests\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostForwardingRequestsBodyRequestHeaders;

final class Request extends DTO
{
    #[Length(max: 5000)]
    public string $body;

    public PostForwardingRequestsBodyRequestHeaders $headers;
}
