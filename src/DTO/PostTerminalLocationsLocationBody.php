<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTerminalLocationsLocationBody extends DTO
{
    public PostTerminalLocationsLocationBodyAddress $address;

    public PostTerminalLocationsLocationBodyAddressKana $address_kana;

    public PostTerminalLocationsLocationBodyAddressKanji $address_kanji;

    public string $configuration_overrides;

    public string $display_name;

    public string $display_name_kana;

    public string $display_name_kanji;

    public StringMap $expand;

    public string|stdClass $metadata;

    public string $phone;
}
