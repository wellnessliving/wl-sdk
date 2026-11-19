<?php

namespace WellnessLiving\Wl\Achieve\Consent;

/**
 * Purposes that an account holder of the Achieve app gives a consent for.
 *
 * Every record of {@link ConsentSql} and every version of the text of a consent ({@link ConsentTextSql}) belongs to
 * one purpose. A consent for one purpose is never a consent for another one.
 *
 * @method static ConsentPurposeEnum idEid(int $id)
 */
class ConsentPurposeEnum
{
  /**
   * Promotional push notifications from WellnessLiving.
   *
   * It is not the permission of the operating system to show notifications, and not the notices that a business
   * sends to its clients.
   *
   * @title Promotional push notifications
   */
  const PUSH_PROMO = 1;
}

?>