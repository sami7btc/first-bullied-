<?php
defined( 'ABSPATH' ) || exit;

function wajhat_occasion_defaults() {
	return [
		'wedding' => [ 'الزواج', [ 'wedding-invitation' => 'دعوة زفاف', 'engagement' => 'خطوبة', 'marriage-contract' => 'عقد قران', 'save-the-date' => 'احجزوا التاريخ', 'henna-night' => 'ليلة الحناء', 'wedding-thanks' => 'شكر بعد الزواج' ] ],
		'graduation' => [ 'التخرج', [ 'graduation-party' => 'دعوة حفل تخرج', 'graduation-announcement' => 'إعلان تخرج', 'graduation-congrats' => 'تهنئة تخرج' ] ],
		'newborn' => [ 'المواليد', [ 'birth-announcement' => 'بشارة مولود', 'baby-shower' => 'استقبال مولود', 'aqiqah' => 'دعوة عقيقة' ] ],
		'eid' => [ 'الأعياد ورمضان', [ 'eid-fitr' => 'عيد الفطر', 'eid-adha' => 'عيد الأضحى', 'ramadan-iftar' => 'دعوة إفطار', 'ramadan-greeting' => 'تهنئة رمضان' ] ],
		'birthday' => [ 'أعياد الميلاد', [ 'kids-birthday' => 'ميلاد أطفال', 'adult-birthday' => 'ميلاد للكبار', 'birthday-greeting' => 'تهنئة عيد ميلاد' ] ],
		'gatherings' => [ 'التجمعات', [ 'family-gathering' => 'جمعة عائلية', 'dinner-invitation' => 'دعوة عشاء', 'housewarming' => 'افتتاح منزل' ] ],
		'congratulations' => [ 'التهاني والشكر', [ 'thank-you' => 'بطاقات شكر', 'promotion' => 'تهنئة ترقية', 'general-congrats' => 'تهنئة عامة' ] ],
		'business' => [ 'مناسبات العمل', [ 'grand-opening' => 'دعوة افتتاح', 'corporate-event' => 'فعالية عمل', 'conference' => 'دعوة مؤتمر' ] ],
	];
}

function wajhat_occasion_links() {
	return wajhat_occasion_children( 0 );
}

function wajhat_occasion_children( $parent_id ) {
	static $groups = null;
	if ( null === $groups ) {
		$groups = [];
		$terms = taxonomy_exists( 'product_cat' ) ? get_terms( [ 'taxonomy' => 'product_cat', 'hide_empty' => false ] ) : [];
		if ( is_wp_error( $terms ) ) {
			return [];
		}
		$parents = array_column( $terms, 'parent' );
		$default = (int) get_option( 'default_product_cat' );
		$current = is_tax( 'product_cat' ) ? get_queried_object() : null;
		$ancestors = $current instanceof WP_Term ? get_ancestors( $current->term_id, 'product_cat', 'taxonomy' ) : [];
		foreach ( $terms as $term ) {
			if ( $term->term_id === $default && ! $term->count && ! in_array( $default, $parents, true ) ) {
				continue;
			}
			$url = get_term_link( $term );
			if ( is_wp_error( $url ) ) {
				continue;
			}
			$active = $current instanceof WP_Term && $term->term_id === $current->term_id;
			$groups[ $term->parent ][] = [
				'term'   => $term,
				'label'  => $term->name,
				'url'    => $url,
				'active' => $active,
				'branch' => $active || in_array( $term->term_id, $ancestors, true ),
			];
		}
		$defaults = wajhat_occasion_defaults();
		$priorities = [ 0 => array_keys( $defaults ) ];
		foreach ( $groups[0] ?? [] as $group ) {
			$slug = $group['term']->slug;
			$priorities[ $group['term']->term_id ] = array_keys( $defaults[ $slug ][1] ?? [] );
		}
		foreach ( array_intersect( array_keys( $priorities ), array_keys( $groups ) ) as $key ) {
			$priority = array_flip( $priorities[ $key ] );
			usort( $groups[ $key ], static function ( $a, $b ) use ( $priority ) {
				return ( $priority[ $a['term']->slug ] ?? PHP_INT_MAX ) <=> ( $priority[ $b['term']->slug ] ?? PHP_INT_MAX );
			} );
		}
	}
	return $groups[ $parent_id ] ?? [];
}

function wajhat_deepest_occasion( $term, $terms ) {
	$depth = count( get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) );
	foreach ( $terms as $candidate ) {
		$candidate_depth = count( get_ancestors( $candidate->term_id, 'product_cat', 'taxonomy' ) );
		if ( $candidate_depth > $depth ) {
			$term = $candidate;
			$depth = $candidate_depth;
		}
	}
	return $term;
}
add_filter( 'woocommerce_breadcrumb_main_term', 'wajhat_deepest_occasion', 10, 2 );
