<?php

namespace WellnessLiving\Thoth\PayProcessor\CyberSource;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Allows to Check Payer Authentication Enrollment request.
 *
 * @method WlModelRequest post() Checks `CyberSource` Payer Authentication enrollment.  Verifies whether the payer must complete additional authentication steps for the transaction  started by {@link \Thoth\PayProcessor\CyberSource\CsPaSetupApi}, returning a JWT and interaction URL when a challenge is required.
 */
class CsPaEnrollmentModel extends WlModelAbstract
{
  /**
   * User device info: 
   *
   * The optional fields go to Cybersource only when the device data collection did not complete. A value that does not
   * suit them is not sent to Cybersource, and does not fail the request.
   *
   * <dl>
   *   <dt>int `i_browser_color_depth`</dt>
   *   <dd>Color depth of the screen in bits per pixel.</dd>
   * 
   *   <dt>int `i_browser_screen_height`</dt>
   *   <dd>User browser screen height.</dd>
   * 
   *   <dt>int `i_browser_screen_width`</dt>
   *   <dd>User browser screen width.</dd>
   * 
   *   <dt>int `i_browser_time_difference`</dt>
   *   <dd>Time difference between UTC and the local time of the browser in minutes, as `getTimezoneOffset()` gives.</dd>
   * 
   *   <dt>string `s_browser_language`</dt>
   *   <dd>Language of the browser, an IETF BCP47 tag.</dd>
   * </dl>
   * @post post
   * @var array
   */
  public $a_device_info = [];

  /**
   * Key of payment transaction that was previously created with {@link CsPaSetupModel}.
   *
   * @post post
   * @var string
   */
  public $k_pay_transaction;

  /**
   * How the device data collection ended: the message of its frame as it was received, or `timeout` if the frame did
   * not answer in the time that the page waits for it.
   *
   * The check of the enrollment goes on in any case. It has no validators: no message of the frame can stop a payment.
   *
   * `null` if the client does not report it: a widget, or a page opened before this field appeared.
   *
   * @post post
   * @var string|null
   */
  public $s_collection = null;

  /**
   * JSON Web Token to include into the request to the second frame.
   *
   * @post result
   * @var string|null
   */
  public $s_jwt;

  /**
   * URL for frontend interaction.
   * This normally means that payer needs to make further steps for the authentication.
   *
   * `null` if no interaction required, and we should proceed with the withdrawal.
   * This normally means that payer is authenticated.
   *
   * If payer is not authenticated, or there is an error occurred during check of the enrollment,
   * this API returns an exception.
   *
   * @post result
   * @var string|null
   */
  public $url_interact;
}

?>