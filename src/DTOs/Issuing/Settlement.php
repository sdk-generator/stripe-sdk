<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\SettlementNetwork;
use \StripeSDK\Enums\Billing\MeterEventAdjustmentStatus;

final class Settlement extends DTO
{
    #[Required, Length(max: 5000)]
    public string $bin;

    #[Required]
    public int $clearing_date;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public int $interchange_fees_amount;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Required]
    public int $net_total_amount;

    #[Required]
    public SettlementNetwork $network;

    #[Required]
    public int $network_fees_amount;

    #[Required, Length(max: 5000)]
    public string $network_settlement_identifier;

    #[Wire('object')]
    public const string OBJECT = 'issuing.settlement';

    #[Required, Length(max: 5000)]
    public string $settlement_service;

    #[Required]
    public MeterEventAdjustmentStatus $status;

    #[Required]
    public int $transaction_amount;

    #[Required]
    public int $transaction_count;
}
