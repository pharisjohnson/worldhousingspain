<?php
/** WHS site data: team, areas, reviews, stats. Values are language-neutral. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function whs_team() {
	return array(
		array(
			'slug'      => 'mariluz',
			'name'      => 'Mari Luz Sánchez',
			'title_key' => 'team_mariluz_title',
			'bio_key'   => 'team_mariluz_bio',
			'photo'     => get_stylesheet_directory_uri() . '/images/mariluz-sanchez.jpg',
			'phones'    => array( 'office' => '+34 966 14 64 70', 'mobile' => '+34 645 44 26 32' ),
		),
		array(
			'slug'      => 'ana',
			'name'      => 'Ana Isabel Obando',
			'title_key' => 'team_ana_title',
			'bio_key'   => 'team_ana_bio',
			'photo'     => get_stylesheet_directory_uri() . '/images/ana-isa.jpg',
			'phones'    => array( 'office' => '+34 966 14 64 70', 'mobile' => '+34 633 75 48 09' ),
		),
	);
}

function whs_areas() {
	return array(
		array( 'slug' => 'moraira',    'name' => 'Moraira',    'tagline_key' => 'area_moraira_tagline' ),
		array( 'slug' => 'javea',      'name' => 'Jávea',      'tagline_key' => 'area_javea_tagline' ),
		array( 'slug' => 'benissa',    'name' => 'Benissa',    'tagline_key' => 'area_benissa_tagline' ),
		array( 'slug' => 'calpe',      'name' => 'Calp',       'tagline_key' => 'area_calpe_tagline' ),
		array( 'slug' => 'altea',      'name' => 'Altea',      'tagline_key' => 'area_altea_tagline' ),
		array( 'slug' => 'alicante',   'name' => 'Alicante',   'tagline_key' => 'area_alicante_tagline' ),
		array( 'slug' => 'elche',      'name' => 'Elche',      'tagline_key' => 'area_elche_tagline' ),
		array( 'slug' => 'denia',      'name' => 'Denia',      'tagline_key' => 'area_denia_tagline' ),
		array( 'slug' => 'santa-pola', 'name' => 'Santa Pola', 'tagline_key' => 'area_santa_pola_tagline' ),
	);
}

function whs_stats() {
	return array(
		array( 'value' => '20+',  'label_key' => 'stat_years_label' ),
		array( 'value' => '500+', 'label_key' => 'stat_sold_label' ),
		array( 'value' => '98%',  'label_key' => 'stat_happy_label' ),
		array( 'value' => '24/7', 'label_key' => 'stat_support_label' ),
	);
}

function whs_reviews() {
	return array(
		array( 'name' => 'Lukas Bartnicki',       'meta' => '15 reviews · 1 photo', 'text' => 'A place to go to if you are interested in buying your dream house! Big shoutout to Damian for his professionalism.' ),
		array( 'name' => 'Ka Wu',                 'meta' => '5 reviews',             'text' => 'Very professional and helpful. I recommend!' ),
		array( 'name' => 'CHILL DEEP HOUSE TROPICAL 2021', 'meta' => 'Local Guide · 9 reviews · 27 photos', 'text' => 'My house was sold in just 15 days. All the paperwork was very quick and easy, the service was fantastic, and now they’re looking for a new house for me. Thank you so much for your dedication to selling so quickly. I highly recommend them!' ),
		array( 'name' => 'MUSICAPARA',            'meta' => 'Local Guide · 397 reviews · 9,256 photos', 'text' => 'World Housing Spain is very professional. They were attentive at all times and gave me plenty of options to choose a house. The service was personalized, and thank you so much for making everything so easy. Highly recommended for buying or selling.' ),
		array( 'name' => 'Magdalena Cieszynska',   'meta' => '2 reviews · 1 photo',  'text' => 'I just bought an apartment with the help of World Housing Spain. Professional approach, top-notch service, and the transaction went very smoothly. I recommend the agency!' ),
		array( 'name' => 'Dominik Pajor',          'meta' => 'Local Guide · 34 reviews · 3 photos', 'text' => 'Damian, thank you very much, great service, I recommend!' ),
	);
}
