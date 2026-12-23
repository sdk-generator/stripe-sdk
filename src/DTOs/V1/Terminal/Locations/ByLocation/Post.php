<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Locations\ByLocation;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Terminal\Locations\ByLocation\Post\{Address, AddressKana, AddressKanji};

final class Post extends DTO
{
    public Address $address;

    public AddressKana $address_kana;

    public AddressKanji $address_kanji;

    public string $configuration_overrides;

    public string $display_name;

    public string $display_name_kana;

    public string $display_name_kanji;

    public StringMap $expand;

    public string|stdClass $metadata;

    public string $phone;
}
