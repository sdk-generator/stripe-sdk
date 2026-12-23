<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Type97;

final class PostCustomersCustomerTaxIdsBody extends DTO
{
    public StringMap $expand;

    #[Required, Length(max: 5000)]
    public Type97 $type;

    #[Required]
    public string $value;
}
