<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BalanceAmountBySourceType extends DTO
{
    public int $bank_account;

    public int $card;

    public int $fpx;
}
