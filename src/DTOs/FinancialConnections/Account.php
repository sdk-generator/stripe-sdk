<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\FinancialConnections;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BankConnectionsResourceAccountNumberDetailsArray;
use \StripeSDK\Collections\FinancialConnections\Account\{Permissions, Subscriptions, SupportedPaymentMethodTypes};
use \StripeSDK\DTOs\{
    BankConnectionsResourceAccountStatusDetails, BankConnectionsResourceAccountholder, BankConnectionsResourceBalance,
    BankConnectionsResourceBalanceRefresh, BankConnectionsResourceOwnershipRefresh,
    BankConnectionsResourceTransactionRefresh
};
use \StripeSDK\Enums\{AccountCategory, AccountStatus, AccountSubcategory};

final class Account extends DTO
{
    public ?BankConnectionsResourceAccountholder $account_holder;

    public ?BankConnectionsResourceAccountNumberDetailsArray $account_numbers;

    public ?BankConnectionsResourceBalance $balance;

    public ?BankConnectionsResourceBalanceRefresh $balance_refresh;

    #[Required]
    public AccountCategory $category;

    #[Required]
    public int $created;

    #[Length(max: 5000), NullableField]
    public ?string $display_name;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required, Length(max: 5000)]
    public string $institution_name;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'financial_connections.account';

    public string|AccountOwnership|null $ownership;

    public ?BankConnectionsResourceOwnershipRefresh $ownership_refresh;

    public ?Permissions $permissions;

    #[Required]
    public AccountStatus $status;

    public BankConnectionsResourceAccountStatusDetails $status_details;

    #[Required]
    public AccountSubcategory $subcategory;

    public ?Subscriptions $subscriptions;

    #[Required]
    public SupportedPaymentMethodTypes $supported_payment_method_types;

    public ?BankConnectionsResourceTransactionRefresh $transaction_refresh;
}
