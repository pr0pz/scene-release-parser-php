<?php

use ReleaseParser\ReleaseParser;

test( 'TV Sports #1', function () {
	$parser = new ReleaseParser( 'NFL.2021.09.26.49ers.Vs.Packers.1080p.WEB.h264-SPORTSNET', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( 'NFL' )
		->and( $parser->get( 'title_extra' ) )->toBe( '49ers Vs. Packers' )
		->and( $parser->get( 'group' ) )->toBe( 'SPORTSNET' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '26.09.2021' )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'format' ) )->toBe( 'h264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'type' ) )->toBe( 'Sports' );
} );

test( 'TV Sports #2', function () {
	$parser = new ReleaseParser( 'Formula1.2021.Russian.Grand.Prix.Highlights.1080p.HDTV.H264-DARKSPORT', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( 'Formula1' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Russian Grand Prix Highlights' )
		->and( $parser->get( 'group' ) )->toBe( 'DARKSPORT' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'source' ) )->toBe( 'HDTV' )
		->and( $parser->get( 'format' ) )->toBe( 'h264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'type' ) )->toBe( 'Sports' );
} );

test( 'TV Sports #3', function () {
	$parser = new ReleaseParser( 'WWE.Friday.Night.Smackdown.2021-09-10.German.HDTVRiP.x264-SPORTY', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( 'WWE Friday Night Smackdown' )
		->and( $parser->get( 'group' ) )->toBe( 'SPORTY' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '10.09.2021' )
		->and( $parser->get( 'source' ) )->toBe( 'HDTV' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Sports' );
} );

test( 'TV Sports #4 - Only year and no TV source', function () {
	$parser = new ReleaseParser( 'Formula1.2023.Hungarian.Grand.Prix.Practice.Two.1080p.WEB.h264-VERUM', 'X264' );

	expect( $parser->get( 'title' ) )->toBe( 'Formula1' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Hungarian Grand Prix Practice Two' )
		->and( $parser->get( 'group' ) )->toBe( 'VERUM' )
		->and( $parser->get( 'year' ) )->toBe( 2023 )
		->and( $parser->get( 'date' ) )->toBeNull()
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'format' ) )->toBe( 'h264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'type' ) )->toBe( 'Sports' );
} );

test( 'TV Sports #5 - False NEW flag', function () {
	$parser = new ReleaseParser( 'MLB.2023.08.09.New.York.Yankees.vs.Chicago.White.Sox.720p.WEB.h264-SPORTSNET', 'TV-X264' );

	expect( $parser->get( 'title' ) )->toBe( 'MLB' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'New York Yankees vs. Chicago White Sox' )
		->and( $parser->get( 'group' ) )->toBe( 'SPORTSNET' )
		->and( $parser->get( 'year' ) )->toBe( 2023 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '09.08.2023' )
		->and( $parser->get( 'flags' ) )->toBeNull()
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'format' ) )->toBe( 'h264' )
		->and( $parser->get( 'resolution' ) )->toBe( '720p' )
		->and( $parser->get( 'type' ) )->toBe( 'Sports' );
} );

test( 'TV Sports #6 - DTM', function () {
	$parser = new ReleaseParser( 'DTM.2019.05.19.Zolder.2.Rennen.GERMAN.HDTVRiP.x264-SKYHD', 'TV-X264' );

	expect( $parser->get( 'title' ) )->toBe( 'DTM' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Zolder 2 Rennen' )
		->and( $parser->get( 'group' ) )->toBe( 'SKYHD' )
		->and( $parser->get( 'year' ) )->toBe( 2019 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '19.05.2019' )
		->and( $parser->get( 'source' ) )->toBe( 'HDTV' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Sports' );
} );

test( 'TV Sports #7 - PSV parsing', function () {
	$parser = new ReleaseParser( 'UEFA.Champions.League.2026.10.13.RB.Leipzig.vs.PSV.720p.WEB.h264-ULTRAS', 'TV' );

	expect( $parser->get( 'title' ) )->toBe( 'UEFA Champions League' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'RB Leipzig vs. PSV' )
		->and( $parser->get( 'group' ) )->toBe( 'ULTRAS' )
		->and( $parser->get( 'year' ) )->toBe( 2026 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '13.10.2026' )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'format' ) )->toBe( 'h264' )
		->and( $parser->get( 'resolution' ) )->toBe( '720p' )
		->and( $parser->get( 'device' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->isType( 'sports' ) )->toBeTrue();
} );

test( 'TV Sports - February 29 in a non-leap year', function () {
	$parser = new ReleaseParser( 'WWE.Experience.2009.02.29.PDTV.XviD-433', 'SPORTS' );

	expect( $parser->get( 'date' ) )->toBeNull()
		->and( $parser->get( 'year' ) )->toBe( 2009 );
} );
