<?php

use ReleaseParser\ReleaseParser;

test( 'Game #1', function () {
	$parser = new ReleaseParser( 'Diablo_II_Resurrected_Update_v1.0.0.3_incl_Offline_Crack_NSW-VENOM', 'games' );

	expect( $parser->get( 'title' ) )->toBe( 'Diablo II Resurrected' )
		->and( $parser->get( 'group' ) )->toBe( 'VENOM' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Incl. Crack', 'Update' ] )
		->and( $parser->get( 'device' ) )->toBe( 'Nintendo Switch' )
		->and( $parser->get( 'version' ) )->toBe( '1.0.0.3' )
		->and( $parser->get( 'type' ) )->toBe( 'Game' )
		->and( $parser->get( 'section' ) )->toBe( 'NSW' );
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
		->and( $parser->get( 'type' ) )->toBe( 'Game' )
		->and( $parser->get( 'section' ) )->toBe( 'Wii' );
} );

test( 'Game - Numbered Atari console', function () {
	$parser = new ReleaseParser( 'Mr_Run_and_Jump_ATARI2600-SUXXORS', 'GAMES-CONSOLE' );

	expect( $parser->get( 'device' ) )->toBe( 'Atari' )
		->and( $parser->get( 'title' ) )->toBe( 'Mr Run and Jump' )
		->and( $parser->get( 'type' ) )->toBe( 'Game' )
		->and( $parser->get( 'section' ) )->toBe( 'GAMES-CONSOLE' );
} );

test( 'Game - NDS suffix identifies a Nintendo DS release', function () {
	$parser = new ReleaseParser( 'Mega_Man_Star_Force_3_Red_Joker_USA_NDS-XPA', 'NDS' );

	expect( $parser->get( 'device' ) )->toBe( 'Nintendo DS' )
		->and( $parser->get( 'type' ) )->toBe( 'Game' )
		->and( $parser->get( 'section' ) )->toBe( 'NDS' );
} );

test( 'Game - PSV before the group identifies the console', function () {
	$parser = new ReleaseParser( 'Spy_Hunter_PSV-TRSI', 'PSV' );

	expect( $parser->get( 'device' ) )->toBe( 'Playstation Vita' )
		->and( $parser->get( 'title' ) )->toBe( 'Spy Hunter' );
} );

test( 'Game - Flags directly before the console stay out of the title', function () {
	$parser = new ReleaseParser( 'LEGO_Movie_Videogame_DiRFiX_PROPER_PSV-TRSI', 'PSV' );

	expect( $parser->get( 'title' ) )->toBe( 'LEGO Movie Videogame' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'DIRFiX', 'Proper' ] )
		->and( $parser->get( 'device' ) )->toBe( 'Playstation Vita' );
} );

test( 'Game - Portable stays in the title before the console', function () {
	$parser = new ReleaseParser( 'Persona_3_Portable_NSW-HR', 'NSW' );

	expect( $parser->get( 'title' ) )->toBe( 'Persona 3 Portable' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Portable' ] )
		->and( $parser->get( 'device' ) )->toBe( 'Nintendo Switch' );
} );

test( 'Game - Keep the edition name before a technical flag', function () {
	$parser = new ReleaseParser( 'One.Piece.Unlimited.World.Red.Deluxe.Edition.PROPER.NSW-BigBlueBox', 'NSW' );

	expect( $parser->get( 'title' ) )->toBe( 'One Piece Unlimited World Red Deluxe Edition' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Deluxe Edition', 'Proper' ] );
} );

test( 'Game #5 - Dreamcast abbreviation DC', function () {
	$parser = new ReleaseParser( 'Sonic.Adventure.DC-GRP', 'games' );

	expect( $parser->get( 'title' ) )->toBe( 'Sonic Adventure' )
		->and( $parser->get( 'flags' ) )->toBeNull()
		->and( $parser->get( 'device' ) )->toBe( 'Sega Dreamcast' )
		->and( $parser->get( 'type' ) )->toBe( 'Game' );
} );

test( 'Versioned game update with a section hint', function () {
	$parser = new ReleaseParser( 'Surviving.Mars.Relaunched.Feeding.the.Future.Update.v1.1.1-RUNE', 'GAMES-DOX' );

	expect( $parser->get( 'type' ) )->toBe( 'Game' )
		->and( $parser->get( 'section' ) )->toBe( 'GAMES-DOX' );
} );

test( 'A game group identifies an update filed under APPS', function () {
	$parser = new ReleaseParser( 'Doom.3.BFG.Edition.Update.v1.0.0.2-PLAYMAGiC', 'APPS' );

	expect( $parser->get( 'type' ) )->toBe( 'Game' )
		->and( $parser->get( 'section' ) )->toBe( 'GAMES-DOX' );
} );

test( 'Trainer without a version selects GAMES-DOX', function () {
	$parser = new ReleaseParser( '007.First.Light.Plus.5.Trainer-PLAYMAGiC' );

	expect( $parser->get( 'type' ) )->toBe( 'Game' )
		->and( $parser->get( 'section' ) )->toBe( 'GAMES-DOX' );
} );

test( 'A year and hyphens in a game trainer do not imply music', function () {
	$parser = new ReleaseParser( 'Skateboard_Park_Tycoon_2004-PLUS-1-TRAINER-PIZZA', 'GAMES-DOX' );

	expect( $parser->get( 'flags' ) )->toBe( [ 'TRAiNER' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Game' )
		->and( $parser->get( 'section' ) )->toBe( 'GAMES-DOX' );
} );

test( '4x4 in a game name preserves the trainer flag', function () {
	$parser = new ReleaseParser( 'Larry.Raglands.4x4.Challenge.Plus.1.Trainer-JMP', 'GAMES-DOX' );

	expect( $parser->get( 'flags' ) )->toBe( [ 'TRAiNER' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Game' )
		->and( $parser->get( 'section' ) )->toBe( 'GAMES-DOX' );
} );

test( 'Trainer Simulator is part of the game title', function () {
	$parser = new ReleaseParser( 'Animal.Trainer.Simulator-TENOKE', 'GAMES' );

	expect( $parser->get( 'title' ) )->toBe( 'Animal Trainer Simulator' )
		->and( $parser->get( 'flags' ) )->toBeNull()
		->and( $parser->get( 'section' ) )->toBe( 'GAMES' );
} );

test( 'Game group resolves a bare 0DAY hint', function () {
	$parser = new ReleaseParser( 'Nascar_Revolution-PARADiGM', '0DAY' );

	expect( $parser->get( 'type' ) )->toBe( 'Game' )
		->and( $parser->get( 'section' ) )->toBe( 'GAMES-0DAY' );
} );

test( 'NCAA Football with a console and no matchup', function () {
	$parser = new ReleaseParser( 'NCAA.Football.2007.USA.UMDRiP.READNFO.PSP-SUSHi', 'PSP' );

	expect( $parser->get( 'type' ) )->toBe( 'Game' )
		->and( $parser->get( 'section' ) )->toBe( 'PSP' );
} );

test( 'The (32) group keeps the preceding region out of the game title', function () {
	$parser = new ReleaseParser( 'NHL_2K2_(Usa)-(32)', 'GAMES' );

	expect( $parser->get( 'group' ) )->toBe( '(32)' )
		->and( $parser->get( 'title' ) )->toBe( 'NHL 2K2' );
} );

test( 'The (64) group allows a preceding language tag', function () {
	$parser = new ReleaseParser( 'Columns_Crown_(Usa)-(64)', 'GAMES' );

	expect( $parser->get( 'group' ) )->toBe( '(64)' )
		->and( $parser->get( 'language' ) )->toBe( [ 'en' => 'English' ] );
} );
