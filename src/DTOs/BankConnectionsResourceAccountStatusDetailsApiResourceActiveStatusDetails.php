<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Action, Cause};

final class BankConnectionsResourceAccountStatusDetailsApiResourceActiveStatusDetails extends DTO
{
    #[Required]
    public Action $action;

    #[Required]
    public Cause $cause;

    #[Required]
    public int $expected_deactivation_date;
}
