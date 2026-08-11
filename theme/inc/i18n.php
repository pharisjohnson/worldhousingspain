<?php
/**
 * WHS i18n layer: whs_t() string lookup per Polylang language.
 * Fallback order: current language -> en -> key name.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

function whs_lang() {
	if ( function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language();
		if ( $lang ) {
			return $lang;
		}
	}
	return 'es';
}

function whs_strings( $lang ) {
	$files = array(
		'es' => 'i18n-es.php',
		'en' => 'i18n-en.php',
		'de' => 'i18n-de.php',
		'nn' => 'i18n-nn.php',
		'ru' => 'i18n-ru.php',
	);
	if ( ! isset( $files[ $lang ] ) ) {
		$lang = 'es';
	}
	static $loaded = array();
	if ( ! isset( $loaded[ $lang ] ) ) {
		$path = __DIR__ . '/' . $files[ $lang ];
		if ( file_exists( $path ) ) {
			$strings = require $path;
			$loaded[ $lang ] = is_array( $strings ) ? $strings : array();
		} else {
			$loaded[ $lang ] = array();
		}
	}
	return $loaded[ $lang ];
}

function whs_t( $key ) {
	$lang = whs_lang();
	$strings = whs_strings( $lang );
	if ( isset( $strings[ $key ] ) && '' !== $strings[ $key ] ) {
		return $strings[ $key ];
	}
	$en = whs_strings( 'en' );
	if ( isset( $en[ $key ] ) && '' !== $en[ $key ] ) {
		return $en[ $key ];
	}
	return $key;
}

function whs_format_price( $amount ) {
	$amount = (float) $amount;
	if ( 'en' === whs_lang() ) {
		return '€' . number_format( $amount, 0, ',', ',' );
	}
	return number_format( $amount, 0, ',', '.' ) . ' €';
}
