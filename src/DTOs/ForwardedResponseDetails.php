<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ForwardedResponseDetailsHeaders;

final class ForwardedResponseDetails extends DTO
{
    #[Required, Length(max: 5000)]
    public string $body;

    #[Required]
    public ForwardedResponseDetailsHeaders $headers;

    #[Required]
    public int $status;
}
