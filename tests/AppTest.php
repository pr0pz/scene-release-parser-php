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

test( 'An app group identifies a video converter despite the MP4 format', function () {
	$parser = new ReleaseParser( 'Xilisoft.MP4.Converter.v3.1.8.0720b.Regged-CGM', 'APPS-0DAY' );

	expect( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-0DAY' );
} );

test( 'Navigation maps without a version or OS use the app group', function () {
	$parser = new ReleaseParser( 'Garmin.City.Navigator.Europe.NTU.2022.20.MULTiLANGUAGE-NAViGON' );

	expect( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS' );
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

test( 'iPad suffix identifies iOS software despite a 0day hint', function () {
	$parser = new ReleaseParser( 'Autodesk.Inc.SketchBook.Pro.v1.3.3.iPad-Lz0PDA', 'APPS-0DAY' );

	expect( $parser->get( 'os' ) )->toBe( 'iOS' )
		->and( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-MOBiLE' );
} );

test( 'iPad followed by iPod Touch identifies iOS software', function () {
	$parser = new ReleaseParser( 'Bug.Princess.2.v1.0.4.iPad.iPod.Touch-oNePiEcEPDA', 'APPS-0DAY' );

	expect( $parser->get( 'os' ) )->toBe( 'iOS' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-MOBiLE' );
} );

test( 'HDR in a PDA camera app name keeps the iPad classification', function () {
	$parser = new ReleaseParser( 'Lucky.Clan.Top.Camera.HDR.and.Slow.Shutter.for.iPad.v4.1.iPad-Lz0PDA', 'APPS-0DAY' );

	expect( $parser->get( 'title' ) )->toBe( 'Lucky Clan Top Camera HDR and Slow Shutter for iPad' )
		->and( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-MOBiLE' );
} );

test( 'iPad inside a desktop product name stays in the title', function () {
	$parser = new ReleaseParser( 'Xilisoft.iPad.Magic.Platinum.v5.7.16.Incl.Keygen-AMPED', 'APPS-0DAY' );

	expect( $parser->get( 'title' ) )->toBe( 'Xilisoft iPad Magic Platinum' )
		->and( $parser->get( 'os' ) )->toBeNull()
		->and( $parser->get( 'section' ) )->toBe( 'APPS-0DAY' );
} );

test( 'Desktop OS takes precedence over a phone in the product name', function () {
	$parser = new ReleaseParser( 'AnyMP4.iPhone.Data.Recovery.v7.3.28.for.MacOSX-BEAN', 'APPS-0DAY' );

	expect( $parser->get( 'title' ) )->toBe( 'AnyMP4 iPhone Data Recovery' )
		->and( $parser->get( 'os' ) )->toBe( 'macOS' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-0DAY' );
} );

test( 'PDA release retains PalmOS alongside Windows without a section hint', function () {
	$parser = new ReleaseParser( 'Dataviz.Documents.To.Go.Premium.v9.000.Italian.WinALL.PalmOS5.Regged.Read.NFO-BiNPDA' );

	expect( $parser->get( 'os' ) )->toBe( [ 'PalmOS', 'Windows' ] )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-MOBiLE' );
} );

test( 'Pocket PC software stays in the mobile section', function () {
	$parser = new ReleaseParser( 'Resco.mForms.DesignerClient.v.1.0.ALL.PPC.Retail-COREPDA', 'APPS-MOBiLE' );

	expect( $parser->get( 'device' ) )->toBe( 'Pocket PC' )
		->and( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-MOBiLE' );
} );

test( 'Repeated PPC tags stay out of the version', function () {
	$parser = new ReleaseParser( 'Ultimate.Car.PPC.v2.8.6.ARM.PPC.Cracked-aSxPDA', 'APPS-0DAY' );

	expect( $parser->get( 'version' ) )->toBe( '2.8.6' )
		->and( $parser->get( 'device' ) )->toBe( 'Pocket PC' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-MOBiLE' );
} );

test( 'PPC on macOS identifies the processor', function () {
	$parser = new ReleaseParser( 'VoodooPad.v2.5.3.Multilanguage.MacOSX.PPC.Cracked-HS', 'APPS-0DAY' );

	expect( $parser->get( 'os' ) )->toBe( 'macOS' )
		->and( $parser->get( 'device' ) )->toBeNull()
		->and( $parser->get( 'section' ) )->toBe( 'APPS-0DAY' );
} );

test( 'J2ME screen dimensions are cleared from TV fields', function () {
	$parser = new ReleaseParser( 'Glu.Mobile.Super.Political.Boxing.240x320.v1.0.4.S60v3.J2ME.Retail-BiNPDA' );

	expect( $parser->get( 'season' ) )->toBeNull()
		->and( $parser->get( 'episode' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-MOBiLE' );
} );

test( 'Keygen from an app group overrides a GAMES-DOX hint', function () {
	$parser = new ReleaseParser( 'Understand.for.Jovial.v1.4.319.Solaris.Incl.Keygenerator-TMG', 'GAMES-DOX' );

	expect( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS' );
} );

test( 'SMS in an application name stays in the title', function () {
	$parser = new ReleaseParser( 'MERCUR.SMS-Pager.Gateway.v1.1.incl.Keygen-iNTENSiON' );

	expect( $parser->get( 'title' ) )->toBe( 'MERCUR SMS-Pager Gateway' )
		->and( $parser->get( 'device' ) )->toBeNull()
		->and( $parser->get( 'section' ) )->toBe( 'APPS' );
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

test( 'A short five-part group preserves the preceding language tag', function () {
	$parser = new ReleaseParser( 'Halo.The.Master.Chief.Collection.Update.1.MULTi2-x.X.RIDDICK.X.x', 'APPS-0DAY' );

	expect( $parser->get( 'group' ) )->toBe( 'x.X.RIDDICK.X.x' )
		->and( $parser->get( 'language' ) )->toBe( [ 'multi' => 'Multilingual' ] );
} );

test( 'The (c)rime exception preserves the original capitalization', function () {
	$parser = new ReleaseParser( 'AmplitubeVST.v1.0.Factory.Presets.for.LAP-(c)Rime', 'APPS' );

	expect( $parser->get( 'group' ) )->toBe( '(c)Rime' )
		->and( $parser->hasValidGroup() )->toBeTrue();
} );

test( 'A version number after v is not a Euro matchup', function () {
	$parser = new ReleaseParser( 'EURO.Calc.v.1.6.PalmOS.PreRegged-CSCPDA', 'APPS-MOBiLE' );

	expect( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-MOBiLE' );
} );

test( 'A GP number alone does not turn a software fix into a race', function () {
	$parser = new ReleaseParser( 'f1.gp2.fix-rzr', 'APPS-0DAY' );

	expect( $parser->get( 'type' ) )->toBe( 'App' )
		->and( $parser->get( 'section' ) )->toBe( 'APPS-0DAY' );
} );
