<?php

namespace WellnessLiving\Wl\Business\Custom\Terms;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Reads and saves custom terms of the Custom Terms settings page.
 *
 * @method WlModelRequest get() Returns the current value of every term slot of {@link \Wl\Business\Custom\Terms\CustomTermsApi::$k_business}.  No access check - the terms a business picked (e.g. "Session" instead of "Class") are not sensitive, and public-facing pages (the booking widget, for example) need them to render their own wording for a client who is not signed in.  Also returns {@link \Wl\Business\Custom\Terms\CustomTermsApi::$a_rule}, the ready rules that apply the terms to the English texts of a client of the API. The rules are as public as the terms they are built from.  While the feature is disabled for the business, the saved terms (the preset of its business type is saved at the creation of the business whether the feature is on or not) are not shown: every term has the platform option, and there are no rules.
 * @method WlModelRequest post() Saves {@link \Wl\Business\Custom\Terms\CustomTermsApi::$a_term_option} as the custom terms of {@link \Wl\Business\Custom\Terms\CustomTermsApi::$k_business}.  Validates every posted term slot and its selected option, then writes. A save may post only some of the slots: the slots that are not posted keep their current words. Each posted slot is checked against the other posted slots and against the current terms of the business (the saved words, and the platform words of the slots that were never saved): two terms may not share a word, except {@link \Wl\Business\Custom\Terms\CustomTermSid::APPOINTMENT} and {@link \Wl\Business\Custom\Terms\CustomTermSid::CLASS_TERM}.
 */
class CustomTermsModel extends WlModelAbstract
{
  /**
   * Replacement rules that turn the default words of the system into the terms the business has chosen.
   *
   * A business may call its clients "patients" or its classes "sessions". WellnessLiving pages do it by replacing the
   * default words in every English text they show. A page of another application (a widget, a mobile application)
   * shows its own texts, so it applies the same rules to them to keep the wording consistent with the pages of the
   * business. This is what these rules are for.
   *
   * The rules are ready to use: they are built for the terms the business has chosen, with the singular, the plural
   * and the article of every word, so the client does not need {@link CustomTermsModel::$a_term_option} to apply them.
   * The list is empty if every term of the business is the system default (or the business does not exist): then
   * there is nothing to replace and the texts are shown as they are.
   *
   * How to apply the rules to a text:
   * - The terms are English words, so apply the rules only to texts in English. Never apply them to a translation
   *   into another language.
   * - Apply them to the text of the interface only: to a label, a hint, a message. Never apply them to the data
   *   that a person typed in (a name, a description, a comment): "Client" in the name of a class must stay.
   * - Go through the text once, from its beginning to its end. At every place find the first rule of the list that
   *   matches there: the order of the rules is their priority, a more specific rule ("a business") goes before a
   *   general one ("business"). Put the replacement into the result and continue after the found word: the
   *   replacement is never searched by the rules again, so "client" -> "patient" does not turn into anything else.
   * - Do not look into HTML tags (`<b class="client">`) and into placeholders in square brackets (`[client]`): they
   *   are left as they are. Apply the rules to the text before the values of the placeholders are substituted.
   * - A word is found in any letter case and only as a whole word: "client" is found in "Clients" by the rule of the
   *   plural, but never in "clientele". A character of a word is a letter, a digit or an underscore. A space of
   *   `text_search` matches any run of whitespace.
   * - The replacement takes the letter case of the found word: a word in capitals (two letters or more) gets
   *   `text_title` in capitals, a word that starts with a capital letter gets `text_title`, any other word gets
   *   `text_lower`.
   * - A rule with `has_article` also matches the indefinite article "a" or "an" before the word and replaces it:
   *   with "an" if `has_vowel_sound` is `true` and with "a" otherwise, in the letter case of the found article
   *   ("A client" -> "A patient", "A CLIENT" -> "A PATIENT"; for a term that starts with a vowel sound the article
   *   becomes "an", "a client" -> "an advisor").
   * - A rule with `has_end` matches only if no other word follows it: "View all staff" is replaced, "All staff
   *   reports" is not. Another word is a letter, a digit, an underscore or a hyphen after the whitespace.
   * - The texts that must not be changed are marked in the system with the part `no-term` of the context of the
   *   message (`Business account|no-term;Wl.Business.Account`). If your texts have such a mark, leave them as they
   *   are.
   *
   * The rules depend on the terms of the business, which the business may change at any moment. Do not copy them
   * into the code of the client: request them for the business and keep them for a short time only.
   *
   * Rules are in order of priority. Each rule has the following structure: 
   *
   * <dl>
   *   <dt>bool `has_article`</dt>
   *   <dd>Whether the rule matches the indefinite article ("a" or "an") before the word and replaces it too.</dd>
   * 
   *   <dt>bool `has_end`</dt>
   *   <dd>
   *     Whether the rule matches only if the word is the last in the text or is followed by a punctuation mark or a
   * tag, not by another word.
   *   </dd>
   * 
   *   <dt>bool `has_vowel_sound`</dt>
   *   <dd>
   *     Whether `text_title` starts with a vowel sound, so the article before it is "an", not "a". Makes sense only
   * if `has_article` is `true`.
   *   </dd>
   * 
   *   <dt>int `id_term`</dt>
   *   <dd>
   *     The term the rule belongs to. One of {@link CustomTermSid} constants. The rules of different terms are mixed
   * in one list, so this is how a client tells them apart.
   *   </dd>
   * 
   *   <dt>bool `is_plural`</dt>
   *   <dd>
   *     `true` if the rule replaces the word with the plural form of the term ("patients"), `false` if with the
   * singular ("patient").
   *   </dd>
   * 
   *   <dt>string `text_lower`</dt>
   *   <dd>Replacement for the word found in lowercase ("patient").</dd>
   * 
   *   <dt>string `text_search`</dt>
   *   <dd>
   *     The word to search for, in lowercase. The letter case of the text is ignored when searching. It may consist
   * of several words separated by spaces ("med spa").
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>
   *     Replacement for the word found with a capital letter ("Patient"). For a word found in capitals use this
   * text in capitals.
   *   </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_rule = [];

  /**
   * Current value of every term slot. Returned by {@link \Wl\Business\Custom\Terms\CustomTermsApi::get()}, posted to
   *
   * <dl>
   *   <dt>int `id_term`</dt>
   *   <dd>Term. One of {@link CustomTermSid} constants.</dd>
   * 
   *   <dt>int|null `id_term_option`</dt>
   *   <dd>
   *     Selected custom term option. Sid class depends on {@link \Wl\Business\Custom\Terms\CustomTermEntity::$id_term}
   * (e.g. for {@link CustomTermSid::CLIENT}, this is one of {@link ClientTermOptionSid} constants).
   * 
   * `null` if the slot has no customization - the business-type default, or the system default
   * if the business type has none either, applies.
   *   </dd>
   * </dl>
   * @get result
   * @post post
   * @var array[]
   */
  public $a_term_option = [];

  /**
   * Business key.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';
}

?>