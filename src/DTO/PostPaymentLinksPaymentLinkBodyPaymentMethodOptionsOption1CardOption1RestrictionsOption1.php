<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentLinksPaymentLinkBodyPaymentMethodOptionsOption1CardOption1RestrictionsOption1 extends DTO
{
    /** @var string|array<array-key, mixed> */
    public string|array $brands_blocked;
}
