<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BankConnectionsResourceAccountNumberDetailsSupportedNetworks;
use \StripeSDK\Enums\{IdentifierType, Status4};

final class BankConnectionsResourceAccountNumberDetails extends DTO
{
    public ?int $expected_expiry_date;

    #[Required]
    public IdentifierType $identifier_type;

    #[Required]
    public Status4 $status;

    #[Required]
    public BankConnectionsResourceAccountNumberDetailsSupportedNetworks $supported_networks;
}
