<?php

namespace WellnessLiving\Wl\Discount;

/**
 * Discount types.
 *
 * Last used ID: 7.
 */
class DiscountRuleSid
{
  /**
   * Discount of the service bundle a service is booked as a part of.
   *
   * @title Discount of a service bundle
   */
  const BUNDLE = 7;

  /**
   * Discount for catalog cart.
   *
   * @title Discount for catalog cart
   */
  const CART = 5;

  /**
   * Discount by discount code.
   *
   * @title Discount by discount code
   */
  const CODE = 4;

  /**
   * Group of custom discounts applied individually to a purchase item.
   */
  const CUSTOM = 6;

  /**
   * Discount by login type.
   *
   * @title Discount by login type
   */
  const LOGIN_TYPE = 1;

  /**
   * Manual discount for element of purchase.
   */
  const MANUAL = 3;

  /**
   * Discount by reward prize.
   *
   * @title Discount by reward prize
   */
  const PRIZE = 2;
}

?>