<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BankConnectionsResourceAccountNumberDetailsSupportedNetworks;
use \StripeSDK\Enums\{
    BankConnectionsResourceAccountNumberDetailsIdentifierType, BankConnectionsResourceAccountNumberDetailsStatus
};

final class BankConnectionsResourceAccountNumberDetails extends DTO
{
    public ?int $expected_expiry_date;

    #[Required]
    public BankConnectionsResourceAccountNumberDetailsIdentifierType $identifier_type;

    #[Required]
    public BankConnectionsResourceAccountNumberDetailsStatus $status;

    #[Required]
    public BankConnectionsResourceAccountNumberDetailsSupportedNetworks $supported_networks;
}
