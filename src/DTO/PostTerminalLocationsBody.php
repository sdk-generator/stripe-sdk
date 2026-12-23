<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTerminalLocationsBody extends DTO
{
    public PostTerminalLocationsBodyAddress $address;

    public PostTerminalLocationsBodyAddressKana $address_kana;

    public PostTerminalLocationsBodyAddressKanji $address_kanji;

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
