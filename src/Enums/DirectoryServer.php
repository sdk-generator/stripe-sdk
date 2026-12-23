<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum DirectoryServer: string
{
    case AmericanExpress = 'american_express';
    case CartesBancaires = 'cartes_bancaires';
    case Discover = 'discover';
    case Mastercard = 'mastercard';
    case Visa = 'visa';
}
