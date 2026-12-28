<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodDetailsCardPresentOfflineType;

final class PaymentMethodDetailsCardPresentOffline extends DTO
{
    public ?int $stored_at;

    public ?PaymentMethodDetailsCardPresentOfflineType $type;
}
