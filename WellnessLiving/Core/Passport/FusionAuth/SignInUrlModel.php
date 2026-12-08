<?php

namespace WellnessLiving\Core\Passport\FusionAuth;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Gives the address to which a view of the application sends the browser to sign the user in on `FusionAuth`.
 *
 * The sign-in page of `FusionAuth` ({@link SignInController}) takes the return URL only when the server has encoded and
 * It sends the plain URL of the
 * view where the user must return, and gets the address of the page to which the whole window must be redirected.
 *
 * @method WlModelRequest get() Makes the address of the sign-in on `FusionAuth`.  Signs the return URL, so that the sign-in page of `FusionAuth` accepts it, and gives the address of the page that starts the sign-in. The address is empty if the application must show its own sign-in form.
 */
class SignInUrlModel extends WlModelAbstract
{
  /**
   * The key of the business whose sign-in form the application shows.
   *
   * `null` if the form does not belong to a business: the user signs in on the form of the main page.
   *
   * @get get
   * @var string|null
   */
  public $k_business = null;

  /**
   * The URL to which the user must return after the sign-in: the address of the view that has asked for it.
   *
   * Must lead to this site. Empty string for the page that the user came from, or the top page.
   *
   * @get get
   * @var string
   */
  public $url_return = '';

  /**
   * The address to which the browser must be redirected to sign in.
   *
   * Empty string if the form of the application signs in itself: the sign-in through `FusionAuth` is switched off
   * for this form, or the business has no page.
   *
   * @get result
   * @var string
   */
  public $url_sign_in = '';
}

?>