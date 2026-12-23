<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostTokensBodyCardOption1 extends DTO
{
    #[Length(max: 5000)]
    public string $address_city;

    #[Length(max: 5000)]
    public string $address_country;

    #[Length(max: 5000)]
    public string $address_line1;

    #[Length(max: 5000)]
    public string $address_line2;

    #[Length(max: 5000)]
    public string $address_state;

    #[Length(max: 5000)]
    public string $address_zip;

    #[Length(max: 5000)]
    public string $currency;

    #[Length(max: 5000)]
    public string $cvc;

    #[Required, Length(max: 5000)]
    public string $exp_month;

    #[Required, Length(max: 5000)]
    public string $exp_year;

    #[Length(max: 5000)]
    public string $name;

    public PostTokensBodyCardOption1Networks $networks;

    #[Required, Length(max: 5000)]
    public string $number;
}
