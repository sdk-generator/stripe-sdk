<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\FinancialConnections\Session;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\FinancialConnectionsSessionAccountsData;

final class Accounts extends DTO
{
    #[Required]
    public FinancialConnectionsSessionAccountsData $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/financial_connections/accounts'), Length(max: 5000)]
    public string $url;
}
