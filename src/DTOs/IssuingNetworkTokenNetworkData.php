<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type46;

final class IssuingNetworkTokenNetworkData extends DTO
{
    public IssuingNetworkTokenDevice $device;

    public IssuingNetworkTokenMastercard $mastercard;

    #[Required]
    public Type46 $type;

    public IssuingNetworkTokenVisa $visa;

    public IssuingNetworkTokenWalletProvider $wallet_provider;
}
