<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts\Post\Card;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts\Post\Card\Option1\NetworkToken;
use \StripeSDK\Enums\V1\Customers\ByCustomer\BankAccounts\Post\Card\Option1ObjectModel;

final class Option1 extends DTO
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
    public string $cvc;

    #[Length(max: 5000)]
    public string $encrypted;

    #[Required]
    public int $exp_month;

    #[Required]
    public int $exp_year;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $name;

    public NetworkToken $network_token;

    #[Required, Length(max: 5000)]
    public string $number;

    #[Length(max: 5000)]
    public Option1ObjectModel $object;

    #[Length(max: 5000)]
    public string $swipe_data;
}
