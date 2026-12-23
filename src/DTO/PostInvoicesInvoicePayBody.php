<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostInvoicesInvoicePayBody extends DTO
{
    public StringMap $expand;

    public bool $forgive;

    public string $mandate;

    public bool $off_session;

    public bool $paid_out_of_band;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Length(max: 5000)]
    public string $source;
}
