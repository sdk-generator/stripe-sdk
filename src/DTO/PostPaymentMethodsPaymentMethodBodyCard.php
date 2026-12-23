<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodsPaymentMethodBodyCard extends DTO
{
    public int $exp_month;

    public int $exp_year;

    public PostPaymentMethodsPaymentMethodBodyCardNetworks $networks;
}
