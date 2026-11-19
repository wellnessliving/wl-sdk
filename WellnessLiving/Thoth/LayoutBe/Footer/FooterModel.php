<?php

namespace WellnessLiving\Thoth\LayoutBe\Footer;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Entry point to get information required to render the site footer.
 *
 * @method WlModelRequest get() Loads the data required to render the site footer for the given business.  Loads the business's white-label status and derives whether the "Powered by WellnessLiving" branding and the Terms and Conditions link should be shown in the footer. The result is stored in {@link \Thoth\LayoutBe\Footer\FooterApi::$show_term}. The URL of the tour page of the business type, which the badge links to, is loaded into {@link \Thoth\LayoutBe\Footer\FooterApi::$url_tour}. For a business with a white-label plan of the Achieve client app the links to the app in the stores are loaded too.
 */
class FooterModel extends WlModelAbstract
{
  /**
   * Whether the business has a white-label plan of the Achieve client app.
   *
   * `true` if it has: the footer shows the links to the app in the stores, {@link FooterModel::$url_apple_store} and
   * {@link FooterModel::$url_google_play}; `false` otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_white_label_achieve = false;

  /**
   * Business key to get footer data for.
   *
   * @get get
   * @var string
   */
  public $k_business = '0';

  /**
   * Whether the "Powered by WellnessLiving" branding and Terms & Conditions links are shown in the footer.
   *
   * `true` to show them; `false` for white-label businesses, which must not display WellnessLiving branding.
   *
   * @get result
   * @var bool
   */
  public $show_term = false;

  /**
   * URL of the Achieve client app of the business in the Apple App Store, for example
   * `https://apps.apple.com/app/id1234567890`.
   *
   * An empty string if the business has no white-label plan of the Achieve client app
   * ({@link FooterModel::$is_white_label_achieve}), or the URL is not set.
   *
   * @get result
   * @var string
   */
  public $url_apple_store = '';

  /**
   * URL of the Achieve client app of the business in Google Play, for example
   * `https://play.google.com/store/apps/details?id=com.example.app`.
   *
   * An empty string if the business has no white-label plan of the Achieve client app
   * ({@link FooterModel::$is_white_label_achieve}), or the URL is not set.
   *
   * @get result
   * @var string
   */
  public $url_google_play = '';

  /**
   * URL of the tour page of the business type on the site of `WellnessLiving`.
   *
   * The "Powered by" badge of the footer links to this page, for example `https://example.com/crossfit/software/`.
   * A business whose type has no tour page of its own gets the URL of the default tour page.
   *
   * @get result
   * @var string
   */
  public $url_tour = '';
}

?>