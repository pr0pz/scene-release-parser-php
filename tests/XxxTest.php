<?php

use ReleaseParser\ReleaseParser;

test( 'XXX #1 - Website/Publisher + Date + Title', function () {
	$parser = new ReleaseParser( 'NaughtyAmerica.com_17.10.12.Sloan.Harper.Sean.Lawless.Dirty.Wives.Club.XXX.IMAGESET-FuGLi', 'imgset' );

	expect( $parser->get( 'title' ) )->toBe( 'NaughtyAmerica.com' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Sloan Harper Sean Lawless Dirty Wives Club' )
		->and( $parser->get( 'group' ) )->toBe( 'FuGLi' )
		->and( $parser->get( 'year' ) )->toBe( '2017' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '12.10.2017' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Imageset', 'XXX' ] )
		->and( $parser->get( 'type' ) )->toBe( 'XXX' )
		->and( $parser->get( 'section' ) )->toBe( 'XXX-iMAGESET' );
} );

test( 'XXX #2 - XXX with episode and special flags', function () {
	$parser = new ReleaseParser( 'Lustery.E727.Leo.And.Madly.A.Happy.Ending.For.Him.XXX.VERTICAL.HRp.MP4-WRB', 'XXX' );

	expect( $parser->get( 'title' ) )->toBe( 'Lustery' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Leo And Madly A Happy Ending For Him' )
		->and( $parser->get( 'group' ) )->toBe( 'WRB' )
		->and( $parser->get( 'episode' ) )->toBe( 727 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'HR', 'Vertical', 'XXX' ] )
		->and( $parser->get( 'format' ) )->toBe( 'MP4' )
		->and( $parser->get( 'type' ) )->toBe( 'XXX' );
} );

test( 'XXX #3 - Falsely parsing Ost as musicvideo', function () {
	$parser = new ReleaseParser( 'ClubSweethearts.24.12.25.Amelia.Ost.Sunny.May.And.Kitty.Doll88.Hardcore.XXX.2160p.MP4-VSEX', 'XXX' );

	expect( $parser->get( 'title' ) )->toBe( 'ClubSweethearts' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Amelia Ost Sunny May And Kitty Doll88 Hardcore' )
		->and( $parser->get( 'group' ) )->toBe( 'VSEX' )
		->and( $parser->get( 'year' ) )->toBe( '2024' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '25.12.2024' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'XXX' ] )
		->and( $parser->get( 'source' ) )->toBeNull()
		->and( $parser->get( 'format' ) )->toBe( 'MP4' )
		->and( $parser->get( 'resolution' ) )->toBe( '2160p' )
		->and( $parser->get( 'type' ) )->toBe( 'XXX' )
		->and( $parser->get( 'section' ) )->toBe( 'XXX-HD' );
} );

test( 'XXX #4 - VR180 with 3630p resolution', function () {
	$parser = new ReleaseParser( 'VirtualTaboo.26.06.16.Boni.XXX.VR180.3630p.MP4-Narcos', 'XXX' );

	expect( $parser->get( 'flags' ) )->toBe( [ 'VR180', 'XXX' ] )
		->and( $parser->get( 'resolution' ) )->toBe( '3630p' )
		->and( $parser->get( 'section' ) )->toBe( 'XXX-HD' );
} );

test( 'XXX #5 - Hyphenated imageset publisher takes precedence over music', function () {
	$parser = new ReleaseParser( 'Met-Art.com_14.10.29.Nancy.A.Jouer.XXX.IMAGESET-FuGLi', 'XXX-iMAGESET' );

	expect( $parser->get( 'type' ) )->toBe( 'XXX' )
		->and( $parser->get( 'title' ) )->toBe( 'Met-Art.com' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Nancy A Jouer' );
} );

test( 'XXX #6 - A year before the flag does not indicate an album', function () {
	$parser = new ReleaseParser( 'Ddf-Cup_Com_-_Adrianna_O_2003_November_20-XXX-koCZka', 'XXX' );

	expect( $parser->get( 'type' ) )->toBe( 'XXX' )
		->and( $parser->get( 'year' ) )->toBe( 2003 );
} );

test( 'XXX #7 - Video format with a year after the flag', function () {
	$parser = new ReleaseParser( 'Doda-XXX-PL-x264-2011-WMVA', 'XXX' );

	expect( $parser->get( 'type' ) )->toBe( 'XXX' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' );
} );

test( 'Complete DVD takes precedence over the generic section', function () {
	$parser = new ReleaseParser( 'Black.DiSC3.XXX.COMPLETE.PAL.DVDR-LOVEXXX' );

	expect( $parser->get( 'type' ) )->toBe( 'XXX' )
		->and( $parser->get( 'section' ) )->toBe( 'XXX-COMPLETE' );
} );
