<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    BankConnectionsResourceAccountStatusDetailsApiResourceActiveStatusDetailsAction,
    BankConnectionsResourceAccountStatusDetailsApiResourceActiveStatusDetailsCause
};

final class BankConnectionsResourceAccountStatusDetailsApiResourceActiveStatusDetails extends DTO
{
    #[Required]
    public BankConnectionsResourceAccountStatusDetailsApiResourceActiveStatusDetailsAction $action;

    #[Required]
    public BankConnectionsResourceAccountStatusDetailsApiResourceActiveStatusDetailsCause $cause;

    #[Required]
    public int $expected_deactivation_date;
}
