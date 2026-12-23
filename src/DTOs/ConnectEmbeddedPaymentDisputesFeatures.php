<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConnectEmbeddedPaymentDisputesFeatures extends DTO
{
    #[Required]
    public bool $destination_on_behalf_of_charge_management;

    #[Required]
    public bool $dispute_management;

    #[Required]
    public bool $refund_management;

    #[Required]
    public bool $smart_disputes_management;
}
