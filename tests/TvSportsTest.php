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

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title' ) )->toBe( 'Fussball 1 Bundesliga' )
		->and( $parser->get( 'title_extra' ) )->toBe( '4 Spieltag RB Leipzig vs. FC Bayern Muenchen' );
} );

test( 'Bundesliga with a day-first date', function () {
	$parser = new ReleaseParser( 'Fussball.2.Bundesliga.21.10.2007.SC.Paderborn.07.vs.FC.Carl.Zeiss.Jena.German.WS.dTV.XviD-GEO' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' );
} );

test( 'Hyphenated Frauen-Bundesliga takes precedence over music', function () {
	$parser = new ReleaseParser( 'Frauen-Bundesliga.2026.11.16.Stuttgart.vs.Leverkusen.720p.WEB.h264-ViCEROYS', 'MViD' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' );
} );

test( 'FIFA Womens World Cup with a final before the teams', function () {
	$parser = new ReleaseParser( 'FIFA.Womens.World.Cup.2023.Final.England.Vs.Spain.1080p.HDTV.H264-DARKSPORT' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Final England Vs. Spain' )
		->and( $parser->get( 'flags' ) )->toBeNull();
} );

test( 'UEFA Nations League with a TV hint', function () {
	$parser = new ReleaseParser( 'UEFA.Nations.League.2018.09.10.Sverige.vs.Turkiet.SWEDiSH.720p.HDTV.x264-NEGERLEiF', 'TV-HD-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' );
} );

test( 'USL League One with a WEB source', function () {
	$parser = new ReleaseParser( 'USL.League.One.2019.06.25.North.Texas.SC.vs.FC.Tucson.720p.WEB.H264-LEViTATE', 'TV-WEB-HD-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' );
} );

test( 'Tipsport Extraliga with a date and no resolution', function () {
	$parser = new ReleaseParser( 'Tipsport.Extraliga.2025.11.30.Mlada.Boleslav.vs.Brno.CZECH.HDTV.x264-iCZi', 'TV-SD-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Mlada Boleslav vs. Brno' );
} );

test( 'Tipsport Extraliga with a compact date', function () {
	$parser = new ReleaseParser( 'Tipsport.Extraliga.20210413.Mlada.Boleslav.vs.Trinec.CZECH.720p.HDTV.x264-iCZi', 'TV-HD-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' );
} );

test( 'French Open without a tour prefix', function () {
	$parser = new ReleaseParser( 'French.Open.2019.Day.2.Highlights.HDTV.x264-WiNNiNG' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' );
} );

test( 'WTA tournament with the year after the sponsor', function () {
	$parser = new ReleaseParser( 'WTA.Miami.Open.2018.Final.Sloane.Stephens.Vs.Jelena.Ostapenko.720p.WEB.h264-PYRAMiD', 'X264-HD' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title' ) )->toBe( 'WTA Miami Open' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Final Sloane Stephens Vs. Jelena Ostapenko' );
} );

test( 'iMPACT Wrestling with no section hint', function () {
	$parser = new ReleaseParser( 'iMPACT.Wrestling.2013.10.24.HDTV.x264-KYR' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' );
} );

test( 'CZW broadcast with a short date', function () {
	$parser = new ReleaseParser( 'CZW.12.17.05.TWC.DSR.XviD-KYR', 'PRE' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' );
} );

test( 'NBL season with a short second year', function () {
	$parser = new ReleaseParser( 'NBL.2012-13.Round.21.Cairns.Taipans.vs.Perth.Wildcats.HDTV.x264-W4F', 'TV-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title' ) )->toBe( 'NBL' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Round 21 Cairns Taipans vs. Perth Wildcats' );
} );

test( 'NCAA matchup with a group that resembles a season', function () {
	$parser = new ReleaseParser( 'NCAA.Basketball.2009.03.21.Texas.vs.Duke.PDTV.XviD-T0nK4', 'TV-XViD' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title' ) )->toBe( 'NCAA Basketball' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Texas vs. Duke' );
} );

test( 'NSW in a rugby fixture is a team', function () {
	$parser = new ReleaseParser( 'Super.Rugby.Womens.2019.04.14.NSW.vs.QLD.HDTV.x264-WiNNiNG', 'SPORTS' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'device' ) )->toBeNull()
		->and( $parser->get( 'title_extra' ) )->toBe( 'NSW vs. QLD' );
} );

test( 'St in a club name keeps the full fixture', function () {
	$parser = new ReleaseParser( 'Rugby.Super.League.2012.07.29.St.Helens.vs.Huddersfield.PDTV.x264-W4F', 'TV-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'flags' ) )->toBeNull()
		->and( $parser->get( 'title_extra' ) )->toBe( 'St. Helens vs. Huddersfield' );
} );

test( 'Danish eSuperliga with a round number', function () {
	$parser = new ReleaseParser( 'eSport.eSuperliga.2019.03.19.Round.07.SIF.vs.FCH.DANiSH.720p.WEB.x264-DANES', 'TV-WEB-HD-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' );
} );

test( 'A club suffix that looks like a widescreen flag', function () {
	$parser = new ReleaseParser( 'AFL.2011.Round.15.Adelaide.Crows.vs.Sydney.Swans.WS.PDTV.XviD-WLT', 'TV-XViD' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Round 15 Adelaide Crows vs. Sydney Swans' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Widescreen' ] );
} );

test( 'Spanish round name before a match does not imply German audio', function () {
	$parser = new ReleaseParser( 'FIFA.Mundial.2014.Octavos.De.Final.Costa.Rica.Vs.Grecia.SPANiSH.HDTV.X264-LPH', 'TV-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Octavos De Final Costa Rica Vs. Grecia' )
		->and( $parser->get( 'language' ) )->toBe( [ 'es' => 'Spanish' ] );
} );

test( 'HC belongs to the hockey clubs', function () {
	$parser = new ReleaseParser( 'CHL.2009.HC.Slavia.Prague.VS.Linkoping.HC.SWEDISH.PDTV.XviD-NeverMindTheBollocks', 'TV-XViD' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'HC Slavia Prague VS. Linkoping HC' )
		->and( $parser->get( 'flags' ) )->toBeNull();
} );

test( 'VR before vs belongs to the team name', function () {
	$parser = new ReleaseParser( 'FIFA.Frauen.WM.2015.Achtelfinale.China.VR.vs.Kamerun.GERMAN.720p.HDTV.x264-SAPH1R', 'TV-HD-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Achtelfinale China VR vs. Kamerun' )
		->and( $parser->get( 'flags' ) )->toBeNull();
} );

test( 'Player name before the WEB source', function () {
	$parser = new ReleaseParser( 'Tennis.Australian.Open.2026.Mens.Round.3.Stan.Wawrinka.Vs.Taylor.Fritz.1080p.WEB.h264-EPOWORKS', 'X264-HD' );

	expect( $parser->get( 'type' ) )->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->toBe( 'SPORTS' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Mens Round 3 Stan Wawrinka Vs. Taylor Fritz' )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' );
} );
