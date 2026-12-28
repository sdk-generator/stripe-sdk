<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\FinancialConnections;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\FinancialConnections\Session\{Permissions, Prefetch};
use \StripeSDK\DTOs\{
    BankConnectionsResourceAccountholder, BankConnectionsResourceLinkAccountSessionFilters,
    BankConnectionsResourceLinkAccountSessionLimits, BankConnectionsResourceLinkAccountSessionManualEntry, Token
};
use \StripeSDK\DTOs\FinancialConnections\Session\Accounts;

final class Session extends DTO
{
    public ?BankConnectionsResourceAccountholder $account_holder;

    #[Required]
    public Accounts $accounts;

    public Token $bank_account_token;

    #[Length(max: 5000), NullableField]
    public ?string $client_secret;

    public BankConnectionsResourceLinkAccountSessionFilters $filters;

    #[Required, Length(max: 5000)]
    public string $id;

    public BankConnectionsResourceLinkAccountSessionLimits $limits;

    #[Required]
    public bool $livemode;

    public BankConnectionsResourceLinkAccountSessionManualEntry $manual_entry;

    #[Wire('object')]
    public const string OBJECT = 'financial_connections.session';

    #[Required]
    public Permissions $permissions;

    public ?Prefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
