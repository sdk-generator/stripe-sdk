<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class QuotesResourceComputed extends DTO
{
    public ?QuotesResourceRecurring $recurring;

    #[Required]
    public QuotesResourceUpfront $upfront;
}
