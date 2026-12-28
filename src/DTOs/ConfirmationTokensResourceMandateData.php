<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConfirmationTokensResourceMandateData extends DTO
{
    #[Required]
    public ConfirmationTokensResourceMandateDataResourceCustomerAcceptance $customer_acceptance;
}
