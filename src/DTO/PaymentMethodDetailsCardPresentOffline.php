<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type53;

final class PaymentMethodDetailsCardPresentOffline extends DTO
{
    public ?int $stored_at;

    public ?Type53 $type;
}
