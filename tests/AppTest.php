<?php

use ReleaseParser\ReleaseParser;

test( 'Apps #1', function () {
	$parser = new ReleaseParser( 'RSP.OGG.Vorbis.Player.OCX.v2.5.0-Lz0', 'Apps' );

	expect( $parser->get( 'title' ) )->toBe( 'RSP OGG Vorbis Player OCX' )
		->and( $parser->get( 'group' ) )->toBe( 'Lz0' )
		->and( $parser->get( 'version' ) )->toBe( '2.5.0' )
		->and( $parser->get( 'type' ) )->toBe( 'App' );
} );

test( 'Apps #2', function () {
	$parser = new ReleaseParser( 'ActiveState.Visual.Python.for.VS.2003.v1.8.1.2082.WinNT2K.Incl.Keygenerator-TMG', 'Games' );

	expect( $parser->get( 'title' ) )->toBe( 'ActiveState Visual Python for VS 2003' )
		->and( $parser->get( 'group' ) )->toBe( 'TMG' )
		->and( $parser->get( 'year' ) )->toBe( 2003 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'KEYGEN' ] )
		->and( $parser->get( 'os' ) )->toBe( 'Windows' )
		->and( $parser->get( 'version' ) )->toBe( '1.8.1.2082' )
		->and( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS' );
} );

test( 'Apps #3', function () {
	$parser = new ReleaseParser( 'Aviano.Update.v1.03-ANOMALY', '0day' );

	expect( $parser->get( 'title' ) )->toBe( 'Aviano' )
		->and( $parser->get( 'group' ) )->toBe( 'ANOMALY' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Update' ] )
		->and( $parser->get( 'version' ) )->toBe( '1.03' )
		->and( $parser->get( 'type' ) )->toBe( 'Game' )
		->and( $parser->get( 'section' ) )->toBe( 'GAMES-0DAY' );
} );

test( 'Apps #4', function () {
	$parser = new ReleaseParser( 'QUIZWARE.PRACTICE.TESTS.FOR.COMPUTER.ASSOCIATES.CERTIFICATIONS.V4.84-JGT', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'Quizware Practice Tests For Computer Associates Certifications' )
		->and( $parser->get( 'group' ) )->toBe( 'JGT' )
		->and( $parser->get( 'version' ) )->toBe( '4.84' )
		->and( $parser->get( 'type' ) )->toBe( 'App' );
} );

test( 'Apps #5 - Movie Source and Audio in rls name', function () {
	$parser = new ReleaseParser( 'SurCode.DVD.Professional.DTS.Encoder.v1.0.21.Retail-iNTENSiON', 'Apps' );

	expect( $parser->get( 'title' ) )->toBe( 'SurCode DVD Professional DTS Encoder' )
		->and( $parser->get( 'group' ) )->toBe( 'iNTENSiON' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Retail' ] )
		->and( $parser->get( 'source' ) )->toBeNull()
		->and( $parser->get( 'audio' ) )->toBeNull()
		->and( $parser->get( 'version' ) )->toBe( '1.0.21' )
		->and( $parser->get( 'type' ) )->toBe( 'App' );
} );

test( 'Apps #6 - OS in rls name', function () {
	$parser = new ReleaseParser( 'Schweighofer.Win1A.Lohn.v23.10.4.0.German.WinALL.Incl.Keygen-BLiZZARD', 'Apps' );

	expect( $parser->get( 'title' ) )->toBe( 'Schweighofer Win1A Lohn' )
		->and( $parser->get( 'group' ) )->toBe( 'BLiZZARD' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'KEYGEN' ] )
		->and( $parser->get( 'os' ) )->toBe( 'Windows' )
		->and( $parser->get( 'version' ) )->toBe( '23.10.4.0' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'App' );
} );

test( 'Apps #7 - Remove OS from rls name', function () {
	$parser = new ReleaseParser( 'Broforce.Forever.MacOS-I_KnoW', 'Pre' );

	expect( $parser->get( 'title' ) )->toBe( 'Broforce Forever' )
		->and( $parser->get( 'group' ) )->toBe( 'I_KnoW' )
		->and( $parser->get( 'os' ) )->toBe( 'macOS' )
		->and( $parser->get( 'type' ) )->toBe( 'Game' );
} );

test( 'Apps #8 - Symbian App - dont falsely parse episode and season', function () {
	$parser = new ReleaseParser( 'PocketTorch.AquaCalendar.V1.v1.2.N3650.NGAGE.SX1.S60.SymbianOS.READ.NFO.Cracked-aSxPDA', 'NGAGE' );

	expect( $parser->get( 'title' ) )->toBe( 'PocketTorch AquaCalendar' )
		->and( $parser->get( 'group' ) )->toBe( 'aSxPDA' )
		->and( $parser->get( 'season' ) )->toBeNull()
		->and( $parser->get( 'episode' ) )->toBeNull()
		->and( $parser->get( 'flags' ) )->toBe( [ 'Cracked', 'READNFO' ] )
		->and( $parser->get( 'device' ) )->toBe( 'Nokia N-Gage' )
		->and( $parser->get( 'os' ) )->toBe( 'Symbian' )
		->and( $parser->get( 'version' ) )->toBe( '1.v1' )
		->and( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-MOBiLE' );
} );

test( 'Apps #9 - Win stuff', function () {
	$parser = new ReleaseParser( 'TweakNow.PowerPack.2003.Professional.v1.2.Win.98.ME.2K.XP.RETAIL-iPA', 'APPS' );

	expect( $parser->get( 'title' ) )->toBe( 'TweakNow PowerPack 2003 Professional' )
		->and( $parser->get( 'group' ) )->toBe( 'iPA' )
		->and( $parser->get( 'year' ) )->toBe( 2003 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Retail' ] )
		->and( $parser->get( 'os' ) )->toBe( 'Windows' )
		->and( $parser->get( 'version' ) )->toBe( '1.2' )
		->and( $parser->get( 'type' ) )->toBe( 'App' );
} );

test( 'App section retains the 0day hint', function () {
	$parser = new ReleaseParser( 'ElectraSoft.32bit.Email.Broadcaster.v25.10.31.Incl.Keygen-RLTS', 'APPS-0DAY' );

	expect( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-0DAY' );
} );

test( 'Mobile OS selects the mobile section without a device', function () {
	$parser = new ReleaseParser( 'Duolingo.Language.Lessons.v6.67.ANDROiD-rGPDA' );

	expect( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-MOBiLE' );
} );

test( 'Cover flag takes precedence over the app type', function () {
	$parser = new ReleaseParser( 'SF.CD-Cover.v2.01.Win9xNT.Registered-TRPS' );

	expect( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'COVERS' );
} );

test( 'Uppercase titles capitalize both parts of a hyphenated word', function () {
	$parser = new ReleaseParser( 'AVANTI.CORP.STAR-HSPICE.v97.4.FINAL.CRACKED-RiSE', 'APPS' );

	expect( $parser->get( 'title' ) )->toBe( 'Avanti Corp Star-Hspice' );
} );
