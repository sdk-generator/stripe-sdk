<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostPaymentLinksPaymentLinkBodyCustomFieldsItemNumeric extends DTO
{
    #[Length(max: 255)]
    public string $default_value;

    public int $maximum_length;

    public int $minimum_length;
}
