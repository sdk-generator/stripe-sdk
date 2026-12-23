<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Interval3, Type52};

final class PostInvoicesInvoiceBodyPaymentSettingsPaymentMethodOptionsCardOption1InstallmentsPlanOption1 extends DTO
{
    public int $count;

    public Interval3 $interval;

    #[Required]
    public Type52 $type;
}
