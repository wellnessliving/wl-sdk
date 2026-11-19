<?php

namespace WellnessLiving\Wl\Visit\Kiosk;

/**
 * Results of a scan at the staff check-in kiosk.
 *
 * Last used ID: 5
 */
class ScanResultSid
{
  /**
   * The scanned value is a dynamic barcode of a client that has expired.
   *
   * @title Dynamic barcode expired
   */
  const DYNAMIC_EXPIRED = 4;

  /**
   * The business uses QR codes for the member IDs, and the kiosk does not read them.
   *
   * @title Scan format not supported
   */
  const FORMAT_UNSUPPORTED = 5;

  /**
   * The scanned value identifies an active client that the staff member may see.
   *
   * @title Client found
   */
  const FOUND = 1;

  /**
   * The scanned value identifies a client whose member ID is inactive.
   *
   * @title Member ID inactive
   */
  const MEMBER_INACTIVE = 3;

  /**
   * No client that the staff member may see matches the scanned value.
   *
   * @title Client not found
   */
  const NOT_FOUND = 2;
}

?>