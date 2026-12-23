<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Charge;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ChargeRefundsData;

final class Refunds extends DTO
{
    #[Required]
    public ChargeRefundsData $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
