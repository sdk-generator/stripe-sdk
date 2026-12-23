<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Locations;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Terminal\Locations\Post\{Address, AddressKana, AddressKanji};

final class Post extends DTO
{
    public Address $address;

    public AddressKana $address_kana;

    public AddressKanji $address_kanji;

    #[Length(max: 500)]
    public string $configuration_overrides;

    #[Length(max: 1000)]
    public string $display_name;

    #[Length(max: 1000)]
    public string $display_name_kana;

    #[Length(max: 1000)]
    public string $display_name_kanji;

    public StringMap $expand;

    public string|stdClass $metadata;

    public string $phone;
}
