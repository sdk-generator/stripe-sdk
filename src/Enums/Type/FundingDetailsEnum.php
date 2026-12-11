<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * funding type of the underlying payment method.
 *
 * Used by:
 * - amazon_pay_underlying_payment_method_funding_details.Type
 * - card.Object
 * - deleted_card.Object
 * - insights_resources_payment_evaluation_money_movement_details.Money_movement_type
 * - payment_intent_processing.Type
 * - payments_primitives_payment_records_resource_payment_method_amazon_pay_details_resource_funding.Type
 * - payments_primitives_payment_records_resource_payment_method_revolut_pay_details_resource_funding.Type
 * - revolut_pay_underlying_payment_method_funding_details.Type
 * - ChargesCardDTOVariant1.Object
 * - ByCustomerCardDTOVariant1.Object
 * - BankAccountsCardDTOVariant1.Object
 * - CardsCardDTOVariant1.Object
 * - and 3 more
 */
enum FundingDetailsEnum: string
{
    case Card = 'card';
}
