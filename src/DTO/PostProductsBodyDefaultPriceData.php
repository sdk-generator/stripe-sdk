<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostProductsBodyDefaultPriceDataCurrencyOptions, StringMap};
use \StripeSDK\Enums\TaxBehavior2;

final class PostProductsBodyDefaultPriceData extends DTO
{
    #[Required]
    public string $currency;

    public PostProductsBodyDefaultPriceDataCurrencyOptions $currency_options;

    public PostProductsBodyDefaultPriceDataCustomUnitAmount $custom_unit_amount;

    public StringMap $metadata;

    public PostProductsBodyDefaultPriceDataRecurring $recurring;

    public TaxBehavior2 $tax_behavior;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
