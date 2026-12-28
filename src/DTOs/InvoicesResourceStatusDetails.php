<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InvoicesResourceStatusDetails extends DTO
{
    public InvoicesResourceUncollectibleStatusDetails $uncollectible;
}
