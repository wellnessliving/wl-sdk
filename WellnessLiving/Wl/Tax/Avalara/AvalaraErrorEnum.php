<?php

namespace WellnessLiving\Wl\Tax\Avalara;

/**
 * Classes of an Avalara failure.
 *
 * Stored in the `id_
 *
 * Only {@link AvalaraErrorEnum::RESPONSE} is written today, on a void that Avalara refused. Three more were written
 * with it - an address Avalara can not resolve (1), an outage (2) and an exhausted quota (3) - to tell a bad address
 * from an outage on a failed charge, and nothing ever recorded them, so they were removed on 2026-11-03 with the code
 * that was meant to. Their IDs are not used again.
 *
 * Last used ID: 4.
 *
 * @method static AvalaraErrorEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static AvalaraErrorEnum constantEid(string $s_constant)
 * @method static AvalaraErrorEnum idEid(int $id)
 * @method static AvalaraErrorEnum sidEid(string $sid)
 */
class AvalaraErrorEnum
{
  /**
   * Avalara answered, but the response failed one of the validation checks made before any money moves, or it
   * refused a void.
   */
  const RESPONSE = 4;
}

?>