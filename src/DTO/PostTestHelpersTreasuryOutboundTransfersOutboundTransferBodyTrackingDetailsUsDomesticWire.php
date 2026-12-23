<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostTestHelpersTreasuryOutboundTransfersOutboundTransferBodyTrackingDetailsUsDomesticWire extends DTO
{
    #[Length(max: 5000)]
    public string $chips;

    #[Length(max: 5000)]
    public string $imad;

    #[Length(max: 5000)]
    public string $omad;
}
