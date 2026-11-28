<?php

namespace WellnessLiving\Wl\Utm;

/**
 * Where a client arrived through: the way of the visit that created the client, stored with the UTM values of that
 *
 * A "Direct Link" (a link straight to one purchase option, class or service) is not told from a page of the Client
 * Portal by the code as it is, so such a visit is {@link ArriveEnum::CLIENT_PORTAL} for now. The case is added by its own
 * task, if the product managers want it.
 *
 * @method static ArriveEnum classEid(string $s_class, ?string $s_prefix = null)
 * @method static ArriveEnum constantEid(string $s_constant)
 * @method static ArriveEnum idEid(int $id)
 * @method static ArriveEnum sidEid(string $sid)
 */
class ArriveEnum
{
  /**
   * The client arrived through the lead API.
   */
  const API = 3;

  /**
   * The client arrived through a page of the Client Portal: the booking of a class, an event or an appointment, the
   * store, the sign-up, and the links of the assistant of WellnessLiving to the Client Portal. Every arrival that is
   * not one of the other cases is this one.
   */
  const CLIENT_PORTAL = 2;

  /**
   * The client arrived through a widget of WellnessLiving: on the website of the business, on a website of Presence,
   * or by a link to a widget.
   */
  const WEBSITE_WIDGET = 1;

  /**
   * The client arrived through the action "Create Lead Profile" of Zapier.
   */
  const ZAPIER = 4;
}

?>