<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class SubscriptionsResourceBillingSchedulesAppliesTo extends DTO
{
    public string|Price|null $price;

    #[Wire('type')]
    public const string TYPE = 'price';
}
