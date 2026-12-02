<?php

namespace WellnessLiving\Wl\Promotion\Editor\List;

/**
 * The types of Purchase Options that the dialog "Create a Purchase Option" of the list offers (WL-97153).
 *
 * The type is what staff choose in the first step of the dialog. It is not a program: the program of a new Purchase Option
 * is decided by the type and the service category together ({@link ListModel::$a_create}).
 *
 * Last used ID: 4.
 *
 * @method static ListCreateTypeEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static ListCreateTypeEnum constantEid(string $s_constant)
 * @method static ListCreateTypeEnum idEid(int $id)
 * @method static ListCreateTypeEnum sidEid(string $sid)
 */
class ListCreateTypeEnum
{
  /**
   * A guest pass: lets members bring a guest.
   */
  const GUEST_PASS = 4;

  /**
   * A membership: recurring access, billed on a schedule.
   */
  const MEMBERSHIP = 1;

  /**
   * A package: Purchase Options and products sold together. It has no service category.
   */
  const PACKAGE = 2;

  /**
   * A session pass: a set number of visits or sessions.
   */
  const SESSION_PASS = 3;
}

?>