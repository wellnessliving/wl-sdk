<?php

namespace WellnessLiving\Wl\Visit;

use WellnessLiving\Wl\Schedule\Page\PageListModel;

/**
 * Possible states of the visit: book, attended, cancelled, etc.
 *
 * Last used ID: 9.
 */
class WlVisitSid
{
  /**
   * Client has attended the session.
   */
  const ATTEND = 3;

  /**
   * Active reservation means that user is going to attend the session.
   */
  const BOOK = 1;

  /**
   * Client has cancelled the reservation in time and without penalty.
   */
  const CANCEL = 6;

  /**
   * Client has cancelled the reservation early and qualified for a make-up pass under the business's Make-up
   * Passes policy.
   *
   * Unlike {@link WlVisitSid::CANCEL}, the visit is used and is not returned to the client's pass or membership:
   * the reservation stays on the schedule and on the client's Upcoming Schedule, the same way a
   * {@link WlVisitSid::PENALTY} visit does, and the time slot is open for a new booking. No late-cancel fee is
   * charged. A client-facing or an external (API, SDK, integration) output must show this status as
   * {@link WlVisitSid::CANCEL}. The one exception is {@link PageListModel}, which returns this status
   * to a caller that asks for it by {@link PageListModel::$is_cancel_makeup}.
   *
   * @title Early Cancel (Make-up)
   */
  const CANCEL_MAKEUP = 9;

  /**
   * Client has cancelled his reservation too late.
   */
  const PENALTY = 4;

  /**
   * This state means that visit is registered, but it is unknown is it {@link WlVisitSid::ATTEND}
   * or {@link WlVisitSid::TRUANCY} or {@link WlVisitSid::PENALTY} but definitely one of these states.
   *
   * The real type of this visit must be set manually by staff.
   * Status can be changed automatically to {@link WlVisitSid::ATTEND}.
   *
   * @see WlVisitSid::TRUANCY
   */
  const PENDING = 7;

  /**
   * Visit was removed.
   * Visits with this status are not shown anywhere in system, but still are saved in database.
   */
  const REMOVE = 8;

  /**
   * Client has missed the session without cancellation.
   */
  const TRUANCY = 5;

  /**
   * Reservation in a wait list means that user is going to attend the session if someone will cancel his reservation.
   */
  const WAIT = 2;
}

?>