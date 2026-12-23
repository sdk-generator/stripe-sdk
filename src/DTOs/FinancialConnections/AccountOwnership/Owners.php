<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\FinancialConnections\AccountOwnership;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\FinancialConnectionsAccountOwnershipOwnersData;

final class Owners extends DTO
{
    #[Required]
    public FinancialConnectionsAccountOwnershipOwnersData $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
