<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class InvoicingRule extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'defer_until_credited_items_resolved';
}
