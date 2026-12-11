<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Brand;

/**
 * Card brand. Can be `amex`, `cartes_bancaires`, `diners`, `discover`, `eftpos_au`, `jcb`, `link`, `mastercard`, `unionpay`, `visa` or `unknown`.
 *
 * Used by:
 * - payments_primitives_payment_records_resource_payment_method_card_details.Brand
 * - payments_primitives_payment_records_resource_payment_method_card_details.Network
 */
enum CardDetailsEnum: string
{
    case Amex = 'amex';
    case CartesBancaires = 'cartes_bancaires';
    case Diners = 'diners';
    case Discover = 'discover';
    case EftposAu = 'eftpos_au';
    case Interac = 'interac';
    case Jcb = 'jcb';
    case Link = 'link';
    case Mastercard = 'mastercard';
    case Unionpay = 'unionpay';
    case Unknown = 'unknown';
    case Visa = 'visa';
}
