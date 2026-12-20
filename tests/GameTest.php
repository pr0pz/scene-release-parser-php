<?php

use ReleaseParser\ReleaseParser;

test( 'Game #1', function () {
	$parser = new ReleaseParser( 'Diablo_II_Resurrected_Update_v1.0.0.3_incl_Offline_Crack_NSW-VENOM', 'games' );

	expect( $parser->get( 'title' ) )->toBe( 'Diablo II Resurrected' )
		->and( $parser->get( 'group' ) )->toBe( 'VENOM' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Incl. Crack', 'Update' ] )
		->and( $parser->get( 'device' ) )->toBe( 'Nintendo Switch' )
		->and( $parser->get( 'version' ) )->toBe( '1.0.0.3' )
		->and( $parser->get( 'type' ) )->toBe( 'Game' );
} );

test( 'Game #2 - SImple with device', function () {
	$parser = new ReleaseParser( 'Madshot_NSW-VENOM', 'games' );

	expect( $parser->get( 'title' ) )->toBe( 'Madshot' )
		->and( $parser->get( 'group' ) )->toBe( 'VENOM' )
		->and( $parser->get( 'device' ) )->toBe( 'Nintendo Switch' )
		->and( $parser->get( 'type' ) )->toBe( 'Game' );
} );

test( 'Game #3 - Console disc', function () {
	$parser = new ReleaseParser( 'NFL_Madden_2007_USA_BLUERAY_PS3-PARADOX', 'PS3' );

	expect( $parser->get( 'title' ) )->toBe( 'NFL Madden 2007' )
		->and( $parser->get( 'group' ) )->toBe( 'PARADOX' )
		->and( $parser->get( 'year' ) )->toBe( 2007 )
		->and( $parser->get( 'source' ) )->toBe( 'Console Disc' )
		->and( $parser->get( 'device' ) )->toBe( 'Playstation 3' )
		->and( $parser->get( 'language' ) )->toBe( [ 'en' => 'English' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Game' );
} );

test( 'Game #4', function () {
	$parser = new ReleaseParser( 'Super_Smash_Bros_Brawl_DVD5_PAL_VC_SMD_Wii-WiiLeet', 'Wii' );

	expect( $parser->get( 'title' ) )->toBe( 'Super Smash Bros Brawl' )
		->and( $parser->get( 'group' ) )->toBe( 'WiiLeet' )
		->and( $parser->get( 'disc' ) )->toBe( 5 )
		->and( $parser->get( 'format' ) )->toBe( 'DVDR' )
		->and( $parser->get( 'resolution' ) )->toBe( 'PAL' )
		->and( $parser->get( 'device' ) )->toBe( 'Nintendo WII' )
		->and( $parser->get( 'type' ) )->toBe( 'Game' );
} );

test( 'Game #5 - Dreamcast abbreviation DC', function () {
	$parser = new ReleaseParser( 'Sonic.Adventure.DC-GRP', 'games' );

	expect( $parser->get( 'title' ) )->toBe( 'Sonic Adventure' )
		->and( $parser->get( 'flags' ) )->toBeNull()
		->and( $parser->get( 'device' ) )->toBe( 'Sega Dreamcast' )
		->and( $parser->get( 'type' ) )->toBe( 'Game' );
} );
