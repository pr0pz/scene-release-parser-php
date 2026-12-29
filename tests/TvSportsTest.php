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
		->and( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' );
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
		->and( $parser->get( 'group' ) )->toBe( '433' )
		->and( $parser->get( 'year' ) )->toBe( 2009 );
} );

test( 'La Liga sponsor and Spanish team ending in es', function () {
	$parser = new ReleaseParser( 'La.Liga.EA.Sports.21.11.2026.Deportivo.Alaves.vs.Deportivo.La.Coruna.SPANISH.1080p.HDTV.h264-SOMBRA', 'X264-HD' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title' ) )->toBe( 'La Liga EA Sports' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Deportivo Alaves vs. Deportivo La Coruna' )
		->and( $parser->get( 'language' ) )->toBe( [ 'es' => 'Spanish' ] );
} );

test( 'Bundesliga season with two full years', function () {
	$parser = new ReleaseParser( 'Fussball.1.Bundesliga.2019-2020.4.Spieltag.RB.Leipzig.vs.FC.Bayern.Muenchen.GERMAN.720p.HDTV.x264-edgeTV' );

	expect( $parser->get( 'title' ) )->toBe( 'Fussball 1 Bundesliga' )
		->and( $parser->get( 'title_extra' ) )->toBe( '4 Spieltag RB Leipzig vs. FC Bayern Muenchen' );
} );

test( 'NCAA matchup with a group that resembles a season', function () {
	$parser = new ReleaseParser( 'NCAA.Basketball.2009.02.17.Michigan.St.vs.Purdue.PDTV.XviD-T0nK4', 'TV-XViD' );

	expect( $parser->get( 'title' ) )->toBe( 'NCAA Basketball' )
		->and( $parser->get( 'group' ) )->toBe( 'T0nK4' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Michigan St. vs. Purdue' )
		->and( $parser->get( 'flags' ) )->toBeNull();
} );

test( 'A trailing dot invalidates a sports group without changing the matchup', function () {
	$parser = new ReleaseParser( 'NBA.04.17.1995.Bulls-Heat.XviD-BBV.', 'SPORTS' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Bulls-Heat' );
} );

test( 'Sports title cleanup keeps the episode marker in a rejected group candidate', function () {
	// Synthetic boundary case. No matching NBA playoff episode found in PreDB.
	$parser = new ReleaseParser( 'NBA.Playoffs.Round-One.S01E02.720p.HDTV.x264', 'SPORTS' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' )
		->and( $parser->get( 'title' ) )->toBe( 'NBA Playoffs Round-One' )
		->and( $parser->get( 'episode' ) )->toBe( 2 );
} );

test( 'NSW in a rugby fixture is a team', function () {
	$parser = new ReleaseParser( 'Super.Rugby.Womens.2019.04.14.NSW.vs.QLD.HDTV.x264-WiNNiNG', 'SPORTS' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'device' ) )->toBeNull()
		->and( $parser->get( 'title_extra' ) )->toBe( 'NSW vs. QLD' );
} );

test( 'Spanish round name before a match does not imply German audio', function () {
	$parser = new ReleaseParser( 'FIFA.Mundial.2014.Octavos.De.Final.Costa.Rica.Vs.Grecia.SPANiSH.HDTV.X264-LPH', 'TV-X264' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'Octavos De Final Costa Rica Vs. Grecia' )
		->and( $parser->get( 'flags' ) )->toBeNull()
		->and( $parser->get( 'language' ) )->toBe( [ 'es' => 'Spanish' ] );
} );

test( 'HC belongs to the hockey clubs', function () {
	$parser = new ReleaseParser( 'CHL.2009.HC.Slavia.Prague.VS.Linkoping.HC.SWEDISH.PDTV.XviD-NeverMindTheBollocks', 'TV-XViD' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'HC Slavia Prague VS. Linkoping HC' )
		->and( $parser->get( 'flags' ) )->toBeNull();
} );

test( 'VR before vs belongs to the team name', function () {
	$parser = new ReleaseParser( 'FIFA.Frauen.WM.2015.Achtelfinale.China.VR.vs.Kamerun.GERMAN.720p.HDTV.x264-SAPH1R', 'TV-HD-X264' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'Achtelfinale China VR vs. Kamerun' )
		->and( $parser->get( 'flags' ) )->toBeNull();
} );

test( 'Player name before the WEB source', function () {
	$parser = new ReleaseParser( 'Tennis.Australian.Open.2026.Mens.Round.3.Stan.Wawrinka.Vs.Taylor.Fritz.1080p.WEB.h264-EPOWORKS', 'X264-HD' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'Mens Round 3 Stan Wawrinka Vs. Taylor Fritz' )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' );
} );

test( 'Repeated abbreviations each get one period', function () {
	$parser = new ReleaseParser( 'NCAA.Football.2009.11.07.Ohio.St.Vs.Penn.St.READNFO.720p.HDTV.x264-ESPN', 'TV-HD-X264' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'Ohio St. Vs. Penn St.' );
} );

test( 'Cyclo-cross with a year before the event', function () {
	$parser = new ReleaseParser( 'Cycling.Cyclo.Cross.2026.UCI.World.Cup.Besancon.Men.Elite.1080p.WEB.h264-EPOWORKS', 'X264-HD' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title' ) )->toBe( 'Cycling Cyclo Cross' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'UCI World Cup Besancon Men Elite' );
} );

test( 'UCI cyclo-cross with a year after the event', function () {
	$parser = new ReleaseParser( 'Cycling.UCI.Cyclo.Cross.World.Cup.2026.Antwerpen.Men.Elite.1080p.WEB.h264-EPOWORKS', 'X264-HD' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title' ) )->toBe( 'Cycling UCI Cyclo Cross World Cup' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Antwerpen Men Elite' );
} );

test( 'UEC cyclo-cross without a year', function () {
	$parser = new ReleaseParser( 'Cycling.UEC.Cyclo.Cross.European.Championships.Men.Elite.1080p.WEB.h264-EPOWORKS', 'X264-HD' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title' ) )->toBe( 'Cycling UEC Cyclo Cross European Championships Men Elite' )
		->and( $parser->get( 'title_extra' ) )->toBeNull();
} );
