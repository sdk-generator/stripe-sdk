<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountSessionsBodyComponentsIssuingCardFeatures extends DTO
{
    public bool $card_management;

    public bool $card_spend_dispute_management;

    public bool $cardholder_management;

    public bool $spend_control_management;
}
