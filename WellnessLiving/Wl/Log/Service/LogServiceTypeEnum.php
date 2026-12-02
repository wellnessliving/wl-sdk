<?php

namespace WellnessLiving\Wl\Log\Service;

/**
 * Types of the values that a microservice writes to Edit Log.
 *
 * A
 * microservice that needs anything else sends it as {@link LogServiceTypeEnum::TEXT}.
 *
 * @see LogServiceElementModel
 */
class LogServiceTypeEnum
{
  /**
   * An amount of money, always in the currency of the business. The value is a decimal string, for example `10.00`.
   *
   * @title Amount
   */
  const AMOUNT = 3;

  /**
   * A boolean value.
   *
   * @title Boolean
   */
  const BOOL = 4;

  /**
   * A date without a time, always local. The value is a date in the MySQL format, for example `2026-12-01`.
   *
   * @title Date
   */
  const DATE = 5;

  /**
   * A date and a time, always in UTC. The value is a date and a time in the MySQL format, for example
   * `2026-12-01 10:00:00`.
   *
   * @title Date and time
   */
  const DATETIME = 6;

  /**
   * A number. The value is a numeric string, for example `5`.
   *
   * @title Number
   */
  const NUMBER = 2;

  /**
   * A text. Any other value is sent as a text.
   *
   * @title Text
   */
  const TEXT = 1;

  /**
   * A list of plain strings.
   *
   * @title List
   */
  const TEXT_LIST = 7;
}

?>