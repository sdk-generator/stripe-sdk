<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ForwardedRequestDetailsHeaders;

final class ForwardedRequestDetails extends DTO
{
    #[Required, Length(max: 5000)]
    public string $body;

    #[Required]
    public ForwardedRequestDetailsHeaders $headers;

    #[Wire('http_method')]
    public const string HTTP_METHOD = 'POST';
}
