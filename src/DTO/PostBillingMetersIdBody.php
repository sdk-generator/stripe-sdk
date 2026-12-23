<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostBillingMetersIdBody extends DTO
{
    #[Length(max: 250)]
    public string $display_name;

    public StringMap $expand;
}
