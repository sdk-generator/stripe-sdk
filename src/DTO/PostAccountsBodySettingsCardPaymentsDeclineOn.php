<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodySettingsCardPaymentsDeclineOn extends DTO
{
    public bool $avs_failure;

    public bool $cvc_failure;
}
