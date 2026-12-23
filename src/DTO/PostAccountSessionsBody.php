<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostAccountSessionsBody extends DTO
{
    #[Required]
    public string $account;

    #[Required]
    public PostAccountSessionsBodyComponents $components;

    public StringMap $expand;
}
