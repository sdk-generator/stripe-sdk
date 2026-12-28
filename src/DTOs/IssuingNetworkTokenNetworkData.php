<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\IssuingNetworkTokenNetworkDataType;

final class IssuingNetworkTokenNetworkData extends DTO
{
    public IssuingNetworkTokenDevice $device;

    public IssuingNetworkTokenMastercard $mastercard;

    #[Required]
    public IssuingNetworkTokenNetworkDataType $type;

    public IssuingNetworkTokenVisa $visa;

    public IssuingNetworkTokenWalletProvider $wallet_provider;
}
