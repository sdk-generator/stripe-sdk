<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Status17;

final class FinancialConnectionsTransaction extends DTO
{
    #[Required, Length(max: 5000)]
    public string $account;

    #[Required]
    public int $amount;

    #[Required, Length(max: 5000)]
    public string $currency;

    #[Required, Length(max: 5000)]
    public string $description;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'financial_connections.transaction';

    #[Required]
    public Status17 $status;

    #[Required]
    public BankConnectionsResourceTransactionResourceStatusTransitions $status_transitions;

    #[Required]
    public int $transacted_at;

    #[Required, Length(max: 5000)]
    public string $transaction_refresh;

    #[Required]
    public int $updated;
}
