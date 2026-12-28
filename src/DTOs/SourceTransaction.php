<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SourceTransactionType;

final class SourceTransaction extends DTO
{
    public SourceTransactionAchCreditTransferData $ach_credit_transfer;

    #[Required]
    public int $amount;

    public SourceTransactionChfCreditTransferData $chf_credit_transfer;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    public SourceTransactionGbpCreditTransferData $gbp_credit_transfer;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'source_transaction';

    public SourceTransactionPaperCheckData $paper_check;

    public SourceTransactionSepaCreditTransferData $sepa_credit_transfer;

    #[Required, Length(max: 5000)]
    public string $source;

    #[Required, Length(max: 5000)]
    public string $status;

    #[Required]
    public SourceTransactionType $type;
}
