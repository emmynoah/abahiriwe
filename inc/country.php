<?php
/**
 * Hero identity: nationality flag + country name, and a second flag for the country where the hero serves
 * when it differs (an Australian chef in Rwanda shows Australia + Rwanda).
 * Rule (Emmanuel, 2026-12-12): "We are promoting IDENTITY. A hero is identity and a flag is a big thing."
 * Custom fields: ab_country (ISO 3166-1 alpha-2, e.g. RW) = nationality; ab_serves_in (ISO code) = where they serve.
 * Flags: assets/flags (flag-icons, MIT).
 *
 * @package Abahiriwe
 */

defined( 'ABSPATH' ) || exit;

/** ISO code => English country name. */
function ab_country_names() {
	return array(
		'AD' => 'Andorra',
		'AE' => 'United Arab Emirates',
		'AF' => 'Afghanistan',
		'AG' => 'Antigua and Barbuda',
		'AI' => 'Anguilla',
		'AL' => 'Albania',
		'AM' => 'Armenia',
		'AO' => 'Angola',
		'AQ' => 'Antarctica',
		'AR' => 'Argentina',
		'AS' => 'American Samoa',
		'AT' => 'Austria',
		'AU' => 'Australia',
		'AW' => 'Aruba',
		'AX' => 'Åland Islands',
		'AZ' => 'Azerbaijan',
		'BA' => 'Bosnia and Herzegovina',
		'BB' => 'Barbados',
		'BD' => 'Bangladesh',
		'BE' => 'Belgium',
		'BF' => 'Burkina Faso',
		'BG' => 'Bulgaria',
		'BH' => 'Bahrain',
		'BI' => 'Burundi',
		'BJ' => 'Benin',
		'BL' => 'Saint Barthélemy',
		'BM' => 'Bermuda',
		'BN' => 'Brunei',
		'BO' => 'Bolivia',
		'BQ' => 'Bonaire, Sint Eustatius and Saba',
		'BR' => 'Brazil',
		'BS' => 'Bahamas',
		'BT' => 'Bhutan',
		'BV' => 'Bouvet Island',
		'BW' => 'Botswana',
		'BY' => 'Belarus',
		'BZ' => 'Belize',
		'CA' => 'Canada',
		'CC' => 'Cocos (Keeling) Islands',
		'CD' => 'DR Congo',
		'CF' => 'Central African Republic',
		'CG' => 'Congo',
		'CH' => 'Switzerland',
		'CI' => 'Côte d\'Ivoire',
		'CK' => 'Cook Islands',
		'CL' => 'Chile',
		'CM' => 'Cameroon',
		'CN' => 'People\'s Republic of China',
		'CO' => 'Colombia',
		'CR' => 'Costa Rica',
		'CU' => 'Cuba',
		'CV' => 'Cabo Verde',
		'CW' => 'Curaçao',
		'CX' => 'Christmas Island',
		'CY' => 'Cyprus',
		'CZ' => 'Czechia',
		'DE' => 'Germany',
		'DJ' => 'Djibouti',
		'DK' => 'Denmark',
		'DM' => 'Dominica',
		'DO' => 'Dominican Republic',
		'DZ' => 'Algeria',
		'EC' => 'Ecuador',
		'EE' => 'Estonia',
		'EG' => 'Egypt',
		'EH' => 'Western Sahara',
		'ER' => 'Eritrea',
		'ES' => 'Spain',
		'ET' => 'Ethiopia',
		'FI' => 'Finland',
		'FJ' => 'Fiji',
		'FK' => 'Falkland Islands (Malvinas)',
		'FM' => 'Micronesia',
		'FO' => 'Faroe Islands',
		'FR' => 'France',
		'GA' => 'Gabon',
		'GB' => 'United Kingdom',
		'GD' => 'Grenada',
		'GE' => 'Georgia',
		'GF' => 'French Guiana',
		'GG' => 'Guernsey',
		'GH' => 'Ghana',
		'GI' => 'Gibraltar',
		'GL' => 'Greenland',
		'GM' => 'Republic of The Gambia',
		'GN' => 'Guinea',
		'GP' => 'Guadeloupe',
		'GQ' => 'Equatorial Guinea',
		'GR' => 'Greece',
		'GS' => 'South Georgia and the South Sandwich Islands',
		'GT' => 'Guatemala',
		'GU' => 'Guam',
		'GW' => 'Guinea-Bissau',
		'GY' => 'Guyana',
		'HK' => 'Hong Kong',
		'HM' => 'Heard Island and McDonald Islands',
		'HN' => 'Honduras',
		'HR' => 'Croatia',
		'HT' => 'Haiti',
		'HU' => 'Hungary',
		'ID' => 'Indonesia',
		'IE' => 'Ireland',
		'IL' => 'Israel',
		'IM' => 'Isle of Man',
		'IN' => 'India',
		'IO' => 'British Indian Ocean Territory',
		'IQ' => 'Iraq',
		'IR' => 'Iran',
		'IS' => 'Iceland',
		'IT' => 'Italy',
		'JE' => 'Jersey',
		'JM' => 'Jamaica',
		'JO' => 'Jordan',
		'JP' => 'Japan',
		'KE' => 'Kenya',
		'KG' => 'Kyrgyzstan',
		'KH' => 'Cambodia',
		'KI' => 'Kiribati',
		'KM' => 'Comoros',
		'KN' => 'Saint Kitts and Nevis',
		'KP' => 'North Korea',
		'KR' => 'South Korea',
		'KW' => 'Kuwait',
		'KY' => 'Cayman Islands',
		'KZ' => 'Kazakhstan',
		'LA' => 'Laos',
		'LB' => 'Lebanon',
		'LC' => 'Saint Lucia',
		'LI' => 'Liechtenstein',
		'LK' => 'Sri Lanka',
		'LR' => 'Liberia',
		'LS' => 'Lesotho',
		'LT' => 'Lithuania',
		'LU' => 'Luxembourg',
		'LV' => 'Latvia',
		'LY' => 'Libya',
		'MA' => 'Morocco',
		'MC' => 'Monaco',
		'MD' => 'Moldova',
		'ME' => 'Montenegro',
		'MF' => 'Saint Martin (French part)',
		'MG' => 'Madagascar',
		'MH' => 'Marshall Islands',
		'MK' => 'North Macedonia',
		'ML' => 'Mali',
		'MM' => 'Myanmar',
		'MN' => 'Mongolia',
		'MO' => 'Macao',
		'MP' => 'Northern Mariana Islands',
		'MQ' => 'Martinique',
		'MR' => 'Mauritania',
		'MS' => 'Montserrat',
		'MT' => 'Malta',
		'MU' => 'Mauritius',
		'MV' => 'Maldives',
		'MW' => 'Malawi',
		'MX' => 'Mexico',
		'MY' => 'Malaysia',
		'MZ' => 'Mozambique',
		'NA' => 'Namibia',
		'NC' => 'New Caledonia',
		'NE' => 'Niger',
		'NF' => 'Norfolk Island',
		'NG' => 'Nigeria',
		'NI' => 'Nicaragua',
		'NL' => 'Netherlands',
		'NO' => 'Norway',
		'NP' => 'Nepal',
		'NR' => 'Nauru',
		'NU' => 'Niue',
		'NZ' => 'New Zealand',
		'OM' => 'Oman',
		'PA' => 'Panama',
		'PE' => 'Peru',
		'PF' => 'French Polynesia',
		'PG' => 'Papua New Guinea',
		'PH' => 'Philippines',
		'PK' => 'Pakistan',
		'PL' => 'Poland',
		'PM' => 'Saint Pierre and Miquelon',
		'PN' => 'Pitcairn',
		'PR' => 'Puerto Rico',
		'PS' => 'Palestine',
		'PT' => 'Portugal',
		'PW' => 'Palau',
		'PY' => 'Paraguay',
		'QA' => 'Qatar',
		'RE' => 'Reunion',
		'RO' => 'Romania',
		'RS' => 'Serbia',
		'RU' => 'Russia',
		'RW' => 'Rwanda',
		'SA' => 'Saudi Arabia',
		'SB' => 'Solomon Islands',
		'SC' => 'Seychelles',
		'SD' => 'Sudan',
		'SE' => 'Sweden',
		'SG' => 'Singapore',
		'SH' => 'Saint Helena',
		'SI' => 'Slovenia',
		'SJ' => 'Svalbard and Jan Mayen',
		'SK' => 'Slovakia',
		'SL' => 'Sierra Leone',
		'SM' => 'San Marino',
		'SN' => 'Senegal',
		'SO' => 'Somalia',
		'SR' => 'Suriname',
		'SS' => 'South Sudan',
		'ST' => 'São Tomé and Príncipe',
		'SV' => 'El Salvador',
		'SX' => 'Sint Maarten (Dutch part)',
		'SY' => 'Syria',
		'SZ' => 'Eswatini',
		'TC' => 'Turks and Caicos Islands',
		'TD' => 'Chad',
		'TF' => 'French Southern Territories',
		'TG' => 'Togo',
		'TH' => 'Thailand',
		'TJ' => 'Tajikistan',
		'TK' => 'Tokelau',
		'TL' => 'Timor-Leste',
		'TM' => 'Turkmenistan',
		'TN' => 'Tunisia',
		'TO' => 'Tonga',
		'TR' => 'Türkiye',
		'TT' => 'Trinidad and Tobago',
		'TV' => 'Tuvalu',
		'TW' => 'Taiwan',
		'TZ' => 'Tanzania',
		'UA' => 'Ukraine',
		'UG' => 'Uganda',
		'UM' => 'United States Minor Outlying Islands',
		'US' => 'United States',
		'UY' => 'Uruguay',
		'UZ' => 'Uzbekistan',
		'VA' => 'Vatican City',
		'VC' => 'Saint Vincent and the Grenadines',
		'VE' => 'Venezuela',
		'VG' => 'Virgin Islands, British',
		'VI' => 'Virgin Islands, U.S.',
		'VN' => 'Vietnam',
		'VU' => 'Vanuatu',
		'WF' => 'Wallis and Futuna',
		'WS' => 'Samoa',
		'XK' => 'Kosovo',
		'YE' => 'Yemen',
		'YT' => 'Mayotte',
		'ZA' => 'South Africa',
		'ZM' => 'Zambia',
		'ZW' => 'Zimbabwe',
	);
}

/** Kinyarwanda names where they differ from English (others fall back to English). */
function ab_country_names_rw() {
	return array(
		'BI' => 'Uburundi',
		'CD' => 'RD Kongo',
		'TZ' => 'Tanzaniya',
		'ZA' => 'Afurika y\'Epfo',
		'GB' => 'Ubwongereza',
		'US' => 'Amerika',
		'FR' => 'Ubufaransa',
		'BE' => 'Ububiligi',
		'DE' => 'Ubudage',
		'CN' => 'Ubushinwa',
		'IN' => 'Ubuhinde',
		'NG' => 'Nijeriya',
		'ET' => 'Etiyopiya',
		'AU' => 'Ositaraliya',
		'CA' => 'Kanada',
	);
}

/** Country name in the visitor's language, or '' for an unknown code. */
function ab_country_name( $code ) {
	$code  = strtoupper( (string) $code );
	$names = ab_country_names();
	if ( ! isset( $names[ $code ] ) ) {
		return '';
	}
	$rw = ab_country_names_rw();
	return ( 'rw' === ab_lang() && isset( $rw[ $code ] ) ) ? $rw[ $code ] : $names[ $code ];
}

/** Clean one ISO code from a field: two letters we have a flag for, else ''. */
function ab_clean_country( $raw ) {
	$code = strtoupper( trim( (string) $raw ) );
	return ( preg_match( '/^[A-Z]{2}$/', $code ) && isset( ab_country_names()[ $code ] ) ) ? $code : '';
}

/**
 * The hero's countries: array( nationality, serves_in ), serves_in only when it differs.
 * Fields win; else tuned defaults for the first published heroes (by slug), so flags show before any edit.
 */
function ab_story_countries( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return array();
	}
	$from = ab_clean_country( get_post_meta( $post->ID, 'ab_country', true ) );
	$in   = ab_clean_country( get_post_meta( $post->ID, 'ab_serves_in', true ) );
	if ( ! $from ) {
		$tuned = array(
			'kiggundu'   => 'UG',
			'wode-maya'  => 'GH',
			'gatete'     => 'RW',
			'salima'     => 'RW',
			'gael'       => 'RW',
			'scovia'     => 'RW',
		);
		foreach ( $tuned as $needle => $c ) {
			if ( false !== strpos( $post->post_name, $needle ) ) {
				$from = $c;
				break;
			}
		}
	}
	$out = array();
	if ( $from ) {
		$out[] = $from;
	}
	if ( $in && $in !== $from ) {
		$out[] = $in;
	}
	return $out;
}

/** Flag image for a code. */
function ab_flag( $code, $class = 'ab-flag' ) {
	$code = strtolower( $code );
	return '<img class="' . esc_attr( $class ) . '" src="' . esc_url( get_template_directory_uri() . '/assets/flags/' . $code . '.svg' ) . '" alt="" width="20" height="15" loading="lazy" decoding="async">';
}

/**
 * Country tag: flag + name for each country ("[AU] Australia [RW] Rwanda"), nationality first.
 * Each flag links to that country's gallery (Heroes in Rwanda...).
 * $variant: '' (light, on white), 'dark' (on the slider) or 'big' (story page).
 * $link: false inside another link.
 */
function ab_country_tag( $post = null, $variant = '', $link = true ) {
	$codes = ab_story_countries( $post );
	if ( ! $codes ) {
		return '';
	}
	$html = '<span class="ab-country' . ( $variant ? ' ab-country--' . esc_attr( $variant ) : '' ) . '">';
	foreach ( $codes as $code ) {
		$inner = ab_flag( $code ) . '<span>' . esc_html( ab_country_name( $code ) ) . '</span>';
		$url   = ( $link && function_exists( 'ab_country_url' ) ) ? ab_country_url( $code ) : '';
		if ( $url ) {
			$label = function_exists( 'ab_heroes_in' ) ? ab_heroes_in( $code ) : '';
			$html .= '<a class="ab-country__item" href="' . esc_url( $url ) . '" title="' . esc_attr( $label ) . '">' . $inner . '</a>';
		} else {
			$html .= '<span class="ab-country__item">' . $inner . '</span>';
		}
	}
	return $html . '</span>';
}
