<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class SourceMandateNotification extends DTO
{
    public SourceMandateNotificationAcssDebitData $acss_debit;

    public ?int $amount;

    public SourceMandateNotificationBacsDebitData $bacs_debit;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'source_mandate_notification';

    #[Required, Length(max: 5000)]
    public string $reason;

    public SourceMandateNotificationSepaDebitData $sepa_debit;

    #[Required]
    public Source $source;

    #[Required, Length(max: 5000)]
    public string $status;

    #[Required, Length(max: 5000)]
    public string $type;
}
