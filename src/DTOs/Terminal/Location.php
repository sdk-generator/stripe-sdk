<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Terminal;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\{AddressApiResourceTerminal, LegalEntityJapanAddress};

final class Location extends DTO
{
    #[Required]
    public AddressApiResourceTerminal $address;

    public LegalEntityJapanAddress $address_kana;

    public LegalEntityJapanAddress $address_kanji;

    #[Length(max: 5000)]
    public string $configuration_overrides;

    #[Required, Length(max: 5000)]
    public string $display_name;

    #[Length(max: 5000)]
    public string $display_name_kana;

    #[Length(max: 5000)]
    public string $display_name_kanji;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'terminal.location';

    #[Length(max: 5000)]
    public string $phone;
}
