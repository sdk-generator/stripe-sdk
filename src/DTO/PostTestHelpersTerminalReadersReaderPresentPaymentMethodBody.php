<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Type107;

final class PostTestHelpersTerminalReadersReaderPresentPaymentMethodBody extends DTO
{
    public int $amount_tip;

    public PostTestHelpersTerminalReadersReaderPresentPaymentMethodBodyCard $card;

    public PostTestHelpersTerminalReadersReaderPresentPaymentMethodBodyCardPresent $card_present;

    public StringMap $expand;

    public PostTestHelpersTerminalReadersReaderPresentPaymentMethodBodyInteracPresent $interac_present;

    public Type107 $type;
}
