<?php

namespace WellnessLiving\Wl\Mode;

/**
 * The source of a visit.
 *
 * Last used ID: 36.
 */
class ModeSid
{
  /**
   * Action made via Api Endpoint. Default for leads created via API, unless overridden.
   */
  const API = 28;

  /**
   * Registered through `Azure`.
   */
  const AZURE = 21;

  /**
   * Visit has been checked-in by Brivo Door Access.
   */
  const BRIVO_DOOR_ACCESS = 31;

  /**
   * Purchase created by a bulk billing batch charge.
   */
  const BULK_BILLING = 33;

  /**
   * Visit has been created by `CENTRED`.
   */
  const CENTRED = 23;

  /**
   * Visit has been created by `ClassPass`.
   */
  const CLASSPASS_BOOKING = 8;

  /**
   * Debt paid via collections.
   */
  const COLLECTIONS = 22;

  /**
   * Debt paid via collections.
   */
  const COLLECTIONS_FUTURE = 26;

  /**
   * Action from Concerto.
   */
  const CONCERTO = 27;

  /**
   * Action made via email.
   */
  const EMAIL = 18;

  /**
   * The booking is made by the application of Explorer.
   *
   * The mode is not sent by the application: it is told by the application itself, see
   */
  const EXPLORER = 36;

  /**
   * Indicating that the source is Facebook.
   */
  const FACEBOOK = 20;

  /**
   * Indicating that the source is Google.
   */
  const GOOGLE = 19;

  /**
   * Visit has been created by Google Booking Service.
   */
  const GOOGLE_BOOKING = 7;

  /**
   * Action from Go High Level.
   */
  const GO_HIGH_LEVEL = 30;

  /**
   * Visit has been created by `GymPass`.
   */
  const GYMPASS_BOOKING = 14;

  /**
   * Visit was created during import.
   */
  const IMPORT = 5;

  /**
   * Action made via microsite.
   *
   * It is also names as directory listing.
   */
  const MICROSITE = 12;

  /**
   * Indicating that the source is Microsoft.
   */
  const MICROSOFT = 24;

  /**
   * Client booked session on My Presence Site.
   */
  const MY_PRESENCE_SITE = 13;

  /**
   * Visit has been created by `Passport Door Access`.
   */
  const PASSPORT_DOOR_ACCESS = 32;

  /**
   * Action made via SMS.
   */
  const SMS = 17;

  /**
   * Staff booked session from spa backend.
   */
  const SPA_BACKEND = 4;

  /**
   * Client booked session from spa frontend.
   */
  const SPA_FRONTEND = 3;

  /**
   * Staff member checked the client in at the staff check-in kiosk.
   *
   * @title Staff kiosk
   */
  const STAFF_KIOSK = 35;

  /**
   * Created by system.
   */
  const SYSTEM = 10;

  /**
   * Means that we did not define mode.
   */
  const UNDEFINED = 6;

  /**
   * Sale made automatically on wait list promotion.
   *
   * @title Wait list promotion
   */
  const WAIT_LIST_PROMOTION = 34;

  /**
   * Client booked session from Attendance Web App.
   */
  const WEB_APP_ATTENDANCE = 16;

  /**
   * Client checked-in for the session through Check-In Web App.
   */
  const WEB_APP_CHECK_IN = 15;

  /**
   * Staff booked session for client from website backend.
   */
  const WEB_BACKEND = 2;

  /**
   * Client booked session from website frontend.
   */
  const WEB_FRONTEND = 1;

  /**
   * Action made via widget (purchase, book etc).
   */
  const WIDGET = 11;

  /**
   * Action from Zapier.
   */
  const ZAPIER = 25;
}

?>