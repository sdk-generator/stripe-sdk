<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type55;

final class PaymentMethodDetailsCardPresentOffline extends DTO
{
    public ?int $stored_at;

    public ?Type55 $type;
}
