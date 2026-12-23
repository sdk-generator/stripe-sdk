<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings\IssuerType;

final class Issuer extends DTO
{
    public string $account;

    #[Required]
    public IssuerType $type;
}
