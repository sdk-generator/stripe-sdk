<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\IssuingNetworkTokenNetworkData;
use \StripeSDK\Enums\Issuing\{TokenNetwork, TokenStatus, TokenWalletProvider};

final class Token extends DTO
{
    #[Required]
    public string|Card $card;

    #[Required]
    public int $created;

    #[Length(max: 5000), NullableField]
    public ?string $device_fingerprint;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000)]
    public string $last4;

    #[Required]
    public bool $livemode;

    #[Required]
    public TokenNetwork $network;

    public IssuingNetworkTokenNetworkData $network_data;

    #[Required]
    public int $network_updated_at;

    #[Wire('object')]
    public const string OBJECT = 'issuing.token';

    #[Required]
    public TokenStatus $status;

    public TokenWalletProvider $wallet_provider;
}
