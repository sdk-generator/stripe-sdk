<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostProductsBodyDefaultPriceDataCurrencyOptionsItemTiersItem extends DTO
{
    public int $flat_amount;

    public string $flat_amount_decimal;

    public int $unit_amount;

    public string $unit_amount_decimal;

    #[Required]
    public string|int $up_to;
}
