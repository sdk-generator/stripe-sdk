<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentLinksBodyManagedPayments extends DTO
{
    public bool $enabled;
}
