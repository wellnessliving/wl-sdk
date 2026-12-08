<?php

namespace WellnessLiving\Wl\Profile\Setting\Delete;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Deletes the account of the signed-in client in the given businesses.
 *
 * The account is deleted in the businesses passed in {@link DeleteModel::$a_business}. The deletion anonymizes the
 * profile of the client in those businesses instead of deleting the data. When the client leaves all their
 * businesses, the sign-in credentials of the account are removed too. A staff member may delete clients as well, see
 * {@link DeleteModel::$is_backend}.
 *
 * The
 * documentation of the captcha API describes how to pass it. For this API the action is {@link DeleteCaptcha::CID}.
 *
 * @method WlModelRequest get() Checks whether the users can be deleted from the businesses.  Checks the users of {@link \Wl\Profile\Setting\Delete\DeleteApi::$a_uid} in the businesses of {@link \Wl\Profile\Setting\Delete\DeleteApi::$a_business}, and returns the users that can be deleted in {@link \Wl\Profile\Setting\Delete\DeleteApi::$a_uid_valid} and the reasons for every user in {@link \Wl\Profile\Setting\Delete\DeleteApi::$a_error_info}. When a client checks their own account and it cannot be deleted, the request fails with the reason in {@link \Wl\Profile\Setting\Delete\DeleteApi::$text_reason}.
 * @method WlModelRequest post() Deletes the account of the users from the businesses.  Makes the same checks as {@link \Wl\Profile\Setting\Delete\DeleteApi::get()}, then anonymizes the profiles of the users in the businesses of {@link \Wl\Profile\Setting\Delete\DeleteApi::$a_business} and returns the result for every user in {@link \Wl\Profile\Setting\Delete\DeleteApi::$a_delete_result}. A request of a client may require a captcha, as the description of the endpoint says.
 */
class DeleteModel extends WlModelAbstract
{
  /**
   * The keys of the businesses to delete the account from.
   *
   * Send one business key to delete the account from that business only. Send all the businesses of the client,
   * except the franchisor businesses, to delete the account everywhere. A franchisor business is rejected here; it is
   * removed automatically when the account is deleted from all the other businesses.
   *
   * @get get
   * @post get
   * @var string[]
   */
  public $a_business = [];

  /**
   * The result of the deletion for every user.
   *
   * The key is a user key.  The value is: 
   *
   * <dl>
   *   <dt>bool `is_full_delete`</dt>
   *   <dd>
   *     `true` if the client was deleted from all their businesses, so that the sign-in credentials of the account
   * were removed; `false` otherwise.
   *   </dd>
   * 
   *   <dt>string|null `k_business_left`</dt>
   *   <dd>
   *     The key of a business where the client is still a member. `null` if no business is left.
   * 
   *   </dd>
   * </dl>
   * @post result
   * @var array<string, array>
   */
  public $a_delete_result = [];

  /**
   * The reasons why the account cannot be deleted, for every user.
   *
   * The key is a user key.  The value is: 
   *
   * <dl>
   *   <dt>array[] `a_reason`</dt>
   *   <dd>
   *     The list of the reasons why the client cannot be deleted. Empty if the client can be deleted. Every element
   * is:
   *     <dl>
   *       <dt>string `html_data`</dt>
   *       <dd>Additional data for the text of the reason.</dd>
   * 
   *       <dt>string `text_reason`</dt>
   *       <dd>The reason why the client profile cannot be deleted.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>bool `is_reason_single`</dt>
   *   <dd>`true` if there is exactly one reason, `false` otherwise.</dd>
   * 
   *   <dt>string `text_client`</dt>
   *   <dd>The full name of the client.</dd>
   * 
   *   <dt>string `url_profile`</dt>
   *   <dd>The link to the client profile.</dd>
   * </dl>
   * @get result
   * @post result
   * @var array<string, array>
   */
  public $a_error_info = [];

  /**
   * The keys of the users to delete.
   *
   * When empty, the signed-in user is used. Keys other than the signed-in user are accepted only when
   * {@link DeleteModel::$is_backend} is `true`.
   *
   * @get get
   * @post get
   * @var string[]
   */
  public $a_uid = [];

  /**
   * The keys of the users from {@link DeleteModel::$a_uid} that can be deleted.
   *
   * @get result
   * @post result
   * @var string[]
   */
  public $a_uid_valid = [];

  /**
   * `true` when a staff member deletes clients, `false` when the client deletes their own account.
   *
   * When `true`, the signed-in staff member must have the privilege to delete client profiles in every business of
   * {@link DeleteModel::$a_business}. 
   *
   * @get get
   * @post get
   * @var bool
   */
  public $is_backend = false;

  /**
   * Whether the client can redirect the whole window to the address from {@link DeleteModel::$url_sign_out}.
   *
   * A user who has signed in through `FusionAuth` is signed out of it only by the browser. If this is `true`, and the
   * deleted user has signed in so, the API gives the address of `FusionAuth` that signs the user out.
   *
   * @post post
   * @var bool
   */
  public $is_redirect = false;

  /**
   * The application ID.
   *
   * When set, the Apple Sign-in tokens of the user are revoked when the account is deleted from all the businesses.
   *
   * @get get
   * @post get
   * @var string
   */
  public $text_application = '';

  /**
   * The reason why the account cannot be deleted, returned with the error.
   *
   * @get error
   * @post error
   * @var string
   */
  public $text_reason = '';

  /**
   * The address to which the whole window must be redirected to sign the deleted user out of `FusionAuth`.
   *
   * Empty string if the user has not signed in through `FusionAuth`, was not deleted completely, or the client cannot
   * redirect ({@link DeleteModel::$is_redirect}). The user returns to the sign-in page after that.
   *
   * @post result
   * @var string
   */
  public $url_sign_out = '';
}

?>