<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Brand;

/**
 * The local credit or debit card brand.
 *
 * Used by:
 * - payment_method_details_kr_card.Brand
 * - payment_method_kr_card.Brand
 */
enum KrCardEnum: string
{
    case Bc = 'bc';
    case Citi = 'citi';
    case Hana = 'hana';
    case Hyundai = 'hyundai';
    case Jeju = 'jeju';
    case Jeonbuk = 'jeonbuk';
    case Kakaobank = 'kakaobank';
    case Kbank = 'kbank';
    case Kdbbank = 'kdbbank';
    case Kookmin = 'kookmin';
    case Kwangju = 'kwangju';
    case Lotte = 'lotte';
    case Mg = 'mg';
    case Nh = 'nh';
    case Post = 'post';
    case Samsung = 'samsung';
    case Savingsbank = 'savingsbank';
    case Shinhan = 'shinhan';
    case Shinhyup = 'shinhyup';
    case Suhyup = 'suhyup';
    case Tossbank = 'tossbank';
    case Woori = 'woori';
}
