<?php

namespace WellnessLiving\Wl\Promotion\Editor\List;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\WlProgramCategorySid;
use WellnessLiving\Wl\WlProgramSid;
use WellnessLiving\Wl\WlProgramTypeSid;

/**
 * Gets a page of the list of Purchase Options of a business.
 *
 * @method WlModelRequest get() Gets the page of the list of Purchase Options of the business.  The list holds the Purchase Options of the business that were not removed, filtered by the search words, the status, the type, the service category, the store category and the location, in the requested order. The daily deals, the enrollments, the programs of the services that the business has switched off and the programs that the user has no right to see are never listed.
 */
class ListModel extends WlModelAbstract
{
  /**
   * The optional columns whose data is wanted. Empty to read the default columns only.
   *
   * Each item is one of the {@link ListColumnEnum} cases. The data of a column that is not asked is not read, and its
   * fields are not in the rows. `null` is the same as an empty list: a request that asks for no column does not send the
   * parameter at all.
   *
   * @get get
   * @var array<int>|null
   */
  public $a_column = null;

  /**
   * The types of the Purchase Options that the toolbar can create, in the order of the old page: the session pass, the
   * membership, the package and the guest pass.
   *
   * It does not depend on the filters of the request. The dialog of the creation  chooses the type and then the
   * service category, so every type has its categories; a type that has none is a link to its editor.
   *
   * <dl>
   *   <dt>array[] `a_category`</dt>
   *   <dd>
   *     The service categories that the dialog offers for the type, in the order of the design. The categories that the
   * business turned off are not in it. Empty for the type that has no service category (the package).
   *     <dl>
   *       <dt>int `id_program`</dt>
   *       <dd>The program of the new option of the category. One of the {@link WlProgramSid} constants.</dd>
   * 
   *       <dt>int `id_program_category`</dt>
   *       <dd>The service category. One of the {@link WlProgramCategorySid} constants.</dd>
   * 
   *       <dt>string `url`</dt>
   *       <dd>The link to the editor of a new option of the category.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>int `id_program`</dt>
   *   <dd>
   *     The program of the new option when the type has no service category chosen. One of the {@link WlProgramSid}
   * constants.
   *   </dd>
   * 
   *   <dt>int `id_type`</dt>
   *   <dd>The type of the Purchase Option. One of the {@link ListCreateTypeEnum} cases.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The title of the type.</dd>
   * 
   *   <dt>string `url`</dt>
   *   <dd>The link to the editor of a new option of the type.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_create = [];

  /**
   * The locations of the business that the list can be filtered by, in alphabetical order.
   *
   * It does not depend on the filters of the request, so a page that shows no Purchase Option still has the options of
   * its filters. The locations that were removed are not in it.
   *
   * <dl>
   *   <dt>string `k_location`</dt>
   *   <dd>The key of the location. </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The title of the location.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_filter_location = [];

  /**
   * The service categories that the list can be filtered by: the categories that are enabled for the business.
   *
   * <dl>
   *   <dt>int `id_program_category`</dt>
   *   <dd>The service category. One of the {@link WlProgramCategorySid} constants.</dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The title of the service category.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_filter_program_category = [];

  /**
   * The store categories that the list can be filtered by, in the order of the store. The system category of the
   * Purchase Options that are in no store category is not in it, see {@link ListModel::$is_shop_category_none}.
   *
   * <dl>
   *   <dt>string `k_shop_category`</dt>
   *   <dd>The key of the store category. </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The title of the store category.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_filter_shop_category = [];

  /**
   * The service categories to show. `null` to show every category.
   *
   * Each item is one of the {@link WlProgramCategorySid} constants.
   *
   * @get get
   * @var array<int>|null
   */
  public $a_program_category = null;

  /**
   * The types of the Purchase Options to show. `null` to show every type.
   *
   * Each item is one of the {@link WlProgramTypeSid} constants. A session pass is the three types `LIMIT`, `PASS` and
   * `DURATION` together.
   *
   * @get get
   * @var array<int>|null
   */
  public $a_program_type = null;

  /**
   * The Purchase Options of the requested page, in the requested order.
   * The fields marked "with a column" are in a row only when the column is asked in {@link ListModel::$a_column}.
   *
   * <dl>
   *   <dt>string[] `a_client_group`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::CLIENT_GROUP}. The titles of the client groups that the Purchase
   * Option is only for. Empty if it is not restricted to groups.
   *   </dd>
   * 
   *   <dt>string[] `a_client_type`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::CLIENT_TYPE}. The titles of the client types that the Purchase
   * Option is only for. Empty if it is not restricted to types.
   *   </dd>
   * 
   *   <dt>string[] `a_location`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::LOCATION}. The titles of the locations where the Purchase Option is
   * sold, in alphabetical order. Empty if it is sold in every location. A package is sold where its components
   * and the product options in it are.
   *   </dd>
   * 
   *   <dt>string[] `a_shop_category`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::SHOP_CATEGORY}. The titles of the store categories of the Purchase
   * Option, in alphabetical order. Empty if it is in none.
   *   </dd>
   * 
   *   <dt>int `i_client`</dt>
   *   <dd>
   *     The number of the clients who use the Purchase Option. A client counts once however many purchases they
   * have, the purchases that are finished or cancelled do not count, and the purchases of the copies of the
   * Purchase Option made for one client count under the Purchase Option itself.
   *   </dd>
   * 
   *   <dt>int|null `i_quantity_limit`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::BUY_LIMIT}. How many times one client can buy the Purchase Option.
   * `null` if there is no limit.
   *   </dd>
   * 
   *   <dt>int `id_program`</dt>
   *   <dd>The program of the Purchase Option. One of the {@link WlProgramSid} constants.</dd>
   * 
   *   <dt>int `id_program_category`</dt>
   *   <dd>
   *     The service category of the program of the Purchase Option. One of the {@link WlProgramCategorySid}
   * constants.
   *   </dd>
   * 
   *   <dt>int `id_program_type`</dt>
   *   <dd>The type of the Purchase Option. One of the {@link WlProgramTypeSid} constants.</dd>
   * 
   *   <dt>bool `is_active`</dt>
   *   <dd>Whether the Purchase Option is active now: it is switched on and has not expired.</dd>
   * 
   *   <dt>bool `is_expired`</dt>
   *   <dd>
   *     Whether the Purchase Option is switched on but has expired. It is not active, and it can not be made active
   * here: its expiration date is changed in the editor.
   *   </dd>
   * 
   *   <dt>bool `is_introductory`</dt>
   *   <dd>Whether the Purchase Option is an introductory offer.</dd>
   * 
   *   <dt>bool `is_location_all`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::LOCATION}. Whether the Purchase Option is sold in every location of
   * the business.
   *   </dd>
   * 
   *   <dt>bool `is_online_sell`</dt>
   *   <dd>Whether clients can buy the Purchase Option online. `false` if only the staff can sell it.</dd>
   * 
   *   <dt>bool `is_renew`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::RENEW}. Whether the Purchase Option renews itself.
   *   </dd>
   * 
   *   <dt>string `k_promotion`</dt>
   *   <dd>The key of the Purchase Option. </dd>
   * 
   *   <dt>string `text_create_by`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::CREATE}. Who created the Purchase Option: the word for the
   * franchisor, for an admin, or the public name of a staff member of the business. Empty for anybody else.
   *   </dd>
   * 
   *   <dt>string `text_create_date`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::CREATE}. When the Purchase Option was created, in the time zone and
   * the format of the business.
   *   </dd>
   * 
   *   <dt>string `text_edit_by`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::EDIT}. Who changed the Purchase Option last, named as the creator,
   * or the words for an option that nobody changed.
   *   </dd>
   * 
   *   <dt>string `text_edit_date`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::EDIT}. When the Purchase Option was changed last, or the words for
   * an option that nobody changed.
   *   </dd>
   * 
   *   <dt>string `text_length`</dt>
   *   <dd>
   *     How long the Purchase Option lasts: the number of periods, the last date or the word for no end. Empty if
   * it has no length, as a guest pass.
   *   </dd>
   * 
   *   <dt>string `text_price`</dt>
   *   <dd>The price in the currency of the Purchase Option, or the word for a free one.</dd>
   * 
   *   <dt>string `text_price_period`</dt>
   *   <dd>The period that the price of a membership is paid for. Empty for the other types.</dd>
   * 
   *   <dt>string `text_program_type`</dt>
   *   <dd>The title of the type of the Purchase Option.</dd>
   * 
   *   <dt>string `text_publish`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::PUBLISH}. The date when the Purchase Option is published, in the
   * format of the business. Empty if it is published at once.
   *   </dd>
   * 
   *   <dt>string `text_service_category`</dt>
   *   <dd>The titles of the service categories of the Purchase Option, those of its components for a package.</dd>
   * 
   *   <dt>string `text_terminate`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::STATUS}. The date when the Purchase Option is planned to be switched
   * off, in the format of the business. Empty if none is planned.
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>The title of the Purchase Option in the language of the business.</dd>
   * 
   *   <dt>string `text_unpublish`</dt>
   *   <dd>
   *     With the column {@link ListColumnEnum::UNPUBLISH}. The date when the Purchase Option is unpublished, in the
   * format of the business. Empty if it is published until it is removed.
   *   </dd>
   * 
   *   <dt>string `text_visit`</dt>
   *   <dd>The visits that the Purchase Option includes, with the attending restriction, or the word for no limit.</dd>
   * 
   *   <dt>string `url_edit`</dt>
   *   <dd>The link to the page where the Purchase Option is edited.</dd>
   * 
   *   <dt>string `url_image`</dt>
   *   <dd>The link to the small image of the Purchase Option. Empty if it has no image.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_promotion = [];

  /**
   * The keys of the store categories to show. `null` to show every store category.
   *
   * Each item is the key of a store category of the business. A key of a category that is not active is ignored, a key
   * of a category of another business is refused with the error `category-business-invalid`. The Purchase Options that
   * are in no store category are added by {@link ListModel::$is_shop_category_none}.
   *
   * @get get
   * @var array<string>|null
   */
  public $a_shop_category = null;

  /**
   * The number of the page to read, the first page is 1.
   *
   * @get get
   * @var int
   */
  public $i_page = 1;

  /**
   * The number of the Purchase Options on a page.
   *
   * @get get
   * @var int
   */
  public $i_page_size = 25;

  /**
   * The number of the Purchase Options in the whole list, not only on the requested page.
   *
   * @get result
   * @var int
   */
  public $i_total = 0;

  /**
   * The sort of the list. One of the {@link ListSortEnum} cases.
   *
   * @get get
   * @var int
   */
  public $id_sort = 1;

  /**
   * The status of the Purchase Options to show. One of the {@link ListStatusEnum} cases.
   *
   * @get get
   * @var int
   */
  public $id_status = 3;

  /**
   * Whether the Purchase Options that are in no store category are shown in addition to the requested store
   * categories. It is the only filter by the store categories when
   * {@link ListModel::$a_shop_category} is `null`.
   *
   * @get get
   * @var bool
   */
  public $is_shop_category_none = false;

  /**
   * Whether the list is sorted from the last to the first.
   *
   * @get get
   * @var bool
   */
  public $is_sort_desc = false;

  /**
   * Whether the user may change the status of the Purchase Options (Make active, Make inactive): the privilege of the
   * admin of WellnessLiving, and the setting of the business that may not let its staff do it. The page hides the
   *
   * @get result
   * @var bool
   */
  public $is_status_edit = false;

  /**
   * The key of the business whose Purchase Options are listed.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the location whose Purchase Options are shown. `null` to show the Purchase Options of every location.
   *
   * The Purchase Options that are not limited to any location are always shown.
   *
   * @get get
   * @var string|null
   */
  public $k_location = null;

  /**
   * The words to search in the titles of the Purchase Options, and the beginning of their barcodes. `null` to show
   * every Purchase Option.
   *
   * @get get
   * @var string|null
   */
  public $text_search = null;

  /**
   * The link to the page that imports Purchase Options from a CSV file. An empty string if the user may not import:
   * only an admin of WellnessLiving may.
   *
   * @get result
   * @var string
   */
  public $url_import = '';
}

?>