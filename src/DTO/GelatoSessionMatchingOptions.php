<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Dob;

final class GelatoSessionMatchingOptions extends DTO
{
    public Dob $dob;

    public Dob $name;
}
