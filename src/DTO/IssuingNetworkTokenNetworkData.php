<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Network3;

final class IssuingNetworkTokenNetworkData extends DTO
{
    public IssuingNetworkTokenDevice $device;

    public IssuingNetworkTokenMastercard $mastercard;

    #[Required]
    public Network3 $type;

    public IssuingNetworkTokenVisa $visa;

    public IssuingNetworkTokenWalletProvider $wallet_provider;
}
