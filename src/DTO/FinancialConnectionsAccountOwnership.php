<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class FinancialConnectionsAccountOwnership extends DTO
{
    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Wire('object')]
    public const string OBJECT = 'financial_connections.account_ownership';

    #[Required]
    public FinancialConnectionsAccountOwnershipOwners $owners;
}
