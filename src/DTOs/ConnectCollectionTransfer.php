<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ConnectCollectionTransfer extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Required]
    public string|Account $destination;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'connect_collection_transfer';
}
