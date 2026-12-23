<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PlaceOfSupplyScheme: string
{
    case InboundGoods = 'inbound_goods';
    case Standard = 'standard';
}
