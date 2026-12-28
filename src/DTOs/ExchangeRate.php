<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\NumberMap;

final class ExchangeRate extends DTO
{
    #[Required, Length(max: 5000)]
    public string $id;

    #[Wire('object')]
    public const string OBJECT = 'exchange_rate';

    #[Required]
    public NumberMap $rates;
}
