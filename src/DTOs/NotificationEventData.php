<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ValueMap;

final class NotificationEventData extends DTO
{
    #[Required]
    public ValueMap $object;

    public ValueMap $previous_attributes;
}
