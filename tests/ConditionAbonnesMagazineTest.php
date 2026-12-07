<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/wp-stubs.php';

if ( ! function_exists( 'pods_field' ) ) {
	function pods_field( $name, $single = false ) { return $GLOBALS['on_test_pods'][ $name ] ?? ''; }
}
if ( ! function_exists( 'on_liste_numeros' ) ) {
	function on_liste_numeros( $plans = array() ) {
		$GLOBALS['on_test_plans_demandes'] = $plans;
		return $GLOBALS['on_test_numeros'] ?? array();
	}
}

require_once dirname( __DIR__ ) . '/includes/products/restrict-magazines.php';

/**
 * Règle partagée par l'ancienne section « Abonnés Magazines » et la condition d'affichage Elementor.
 */
class ConditionAbonnesMagazineTest extends TestCase {

	protected function setUp(): void {
		$GLOBALS['on_test_pods']    = array();
		$GLOBALS['on_test_numeros'] = array();
		unset( $GLOBALS['on_test_plans_demandes'] );
	}

	public function test_access_is_unknown_without_issue_number() {
		$this->assertNull( on_magazine_acces_autorise( array( 'on' ) ) );
	}

	public function test_access_is_granted_when_issue_is_in_user_list() {
		$GLOBALS['on_test_pods']['numero'] = 71;
		$GLOBALS['on_test_numeros']        = array( 70, 71 );
		$this->assertTrue( on_magazine_acces_autorise( array( 'on' ) ) );
	}

	public function test_access_is_refused_when_issue_is_missing() {
		$GLOBALS['on_test_pods']['numero'] = 72;
		$GLOBALS['on_test_numeros']        = array( 70, 71 );
		$this->assertFalse( on_magazine_acces_autorise( array( 'on' ) ) );
	}

	public function test_selected_formulas_are_passed_to_the_list() {
		$GLOBALS['on_test_pods']['numero'] = 71;
		on_magazine_acces_autorise( array( 'oned', 'oneda' ) );
		$this->assertSame( array( 'oned', 'oneda' ), $GLOBALS['on_test_plans_demandes'] );
	}

	public function test_empty_selection_means_every_formula() {
		$GLOBALS['on_test_pods']['numero'] = 71;
		on_magazine_acces_autorise( '' );
		$this->assertSame( array(), $GLOBALS['on_test_plans_demandes'] );
	}

	public function test_comparator_is_and_is_not() {
		$this->assertTrue( on_condition_abonnes_resultat( 'is', true ) );
		$this->assertFalse( on_condition_abonnes_resultat( 'is', false ) );
		$this->assertFalse( on_condition_abonnes_resultat( 'is_not', true ) );
		$this->assertTrue( on_condition_abonnes_resultat( 'is_not', false ) );
	}
}
