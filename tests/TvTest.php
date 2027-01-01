<?php

use ReleaseParser\ReleaseParser;

test( 'TV #1 - Multiple episodes: 01-02', function () {
	$parser = new ReleaseParser( 'Full.Metal.Panic.Eps.01-02.INTERNAL.SVCD.DVDrip.DUBBED.DIRFIX-USAnime', 'SVCD' );

	expect( $parser->get( 'title' ) )->toBe( 'Full Metal Panic' )
		->and( $parser->get( 'title_extra' ) )->toBeNull()
		->and( $parser->get( 'group' ) )->toBe( 'USAnime' )
		->and( $parser->get( 'episode' ) )->toBe( '01-02' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'DIRFiX', 'Dubbed', 'Internal' ] )
		->and( $parser->get( 'source' ) )->toBe( 'DVDRip' )
		->and( $parser->get( 'format' ) )->toBe( 'SVCD' )
		->and( $parser->get( 'type' ) )->toBe( 'Anime' );
} );

test( 'TV #2 - Special season + episode pattern: S2.E07', function () {
	$parser = new ReleaseParser( '24.Twenty.Four.S2.E07.German.DVDRiP.Line.Dubbed.SVCD-SOF', 'SVCD' );

	expect( $parser->get( 'title' ) )->toBe( '24 Twenty Four' )
		->and( $parser->get( 'group' ) )->toBe( 'SOF' )
		->and( $parser->get( 'season' ) )->toBe( 2 )
		->and( $parser->get( 'episode' ) )->toBe( 7 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Line dubbed' ] )
		->and( $parser->get( 'source' ) )->toBe( 'DVDRip' )
		->and( $parser->get( 'format' ) )->toBe( 'SVCD' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV' );
} );

test( 'TV #3 - Lots of numbers in title', function () {
	$parser = new ReleaseParser( '24.S02E02.9.00.Uhr.bis.10.00.Uhr.German.DL.TV.Dubbed.DVDRip.SVCD.READ.NFO-c0nFuSed', 'TV' );

	expect( $parser->get( 'title' ) )->toBe( '24' )
		->and( $parser->get( 'title_extra' ) )->toBe( '9 00 Uhr bis 10 00 Uhr' )
		->and( $parser->get( 'group' ) )->toBe( 'c0nFuSed' )
		->and( $parser->get( 'season' ) )->toBe( 2 )
		->and( $parser->get( 'episode' ) )->toBe( 2 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'READNFO', 'TV Dubbed' ] )
		->and( $parser->get( 'source' ) )->toBe( 'DVDRip' )
		->and( $parser->get( 'format' ) )->toBe( 'SVCD' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German', 'multi' => 'Multilingual' ] )
		->and( $parser->get( 'type' ) )->toBe( 'TV' );
} );

test( 'TV #4', function () {
	$parser = new ReleaseParser( 'Direct.Talk.S09E09.Mizutani.Yoshihiro.Relief.Beds.Made.of.Cardboard.1080p.HDTV.H264-DARKFLiX', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( 'Direct Talk' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Mizutani Yoshihiro Relief Beds Made of Cardboard' )
		->and( $parser->get( 'group' ) )->toBe( 'DARKFLiX' )
		->and( $parser->get( 'season' ) )->toBe( 9 )
		->and( $parser->get( 'episode' ) )->toBe( 9 )
		->and( $parser->get( 'source' ) )->toBe( 'HDTV' )
		->and( $parser->get( 'format' ) )->toBe( 'h264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-HD-X264' );
} );

test( 'TV #5 - No episode title given', function () {
	$parser = new ReleaseParser( 'Dark.Net.S01E06.DOC.SUBFRENCH.720p.WEBRip.x264-TiMELiNE', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( 'Dark Net' )
		->and( $parser->get( 'title_extra' ) )->toBeNull()
		->and( $parser->get( 'group' ) )->toBe( 'TiMELiNE' )
		->and( $parser->get( 'season' ) )->toBe( 1 )
		->and( $parser->get( 'episode' ) )->toBe( 6 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Docu', 'Subbed' ] )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'resolution' ) )->toBe( '720p' )
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'DOCU' );
} );

test( 'TV #6 - Old season + episode pattern: 2x14', function () {
	$parser = new ReleaseParser( 'The.X-Files.2x14.Die.Hand.Die.Verletzt.DVDRip.XviD.MultiDub-VeLVeT', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( 'The X-Files' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Die Hand Die Verletzt' )
		->and( $parser->get( 'group' ) )->toBe( 'VeLVeT' )
		->and( $parser->get( 'season' ) )->toBe( 2 )
		->and( $parser->get( 'episode' ) )->toBe( 14 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Dubbed' ] )
		->and( $parser->get( 'source' ) )->toBe( 'DVDRip' )
		->and( $parser->get( 'format' ) )->toBe( 'XViD' )
		->and( $parser->get( 'type' ) )->toBe( 'TV' );
} );

test( 'Magazine in the series title does not imply an ebook', function () {
	$parser = new ReleaseParser( 'People.Magazine.Investigates.S02E10.WEB.x264-CROSSFIT', 'TV-WEB-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'title' ) )->toBe( 'People Magazine Investigates' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-WEB-X264' );
} );

test( 'Dated WEB video without a resolution is TV', function () {
	$parser = new ReleaseParser( 'Coronation.Street.2016.08.31.WEB.x264-HEAT', 'PRE' );

	expect( $parser->get( 'title' ) )->toBe( 'Coronation Street' )
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-WEB-X264' );
} );

test( 'Legacy TV-WEB-SD-X264 hint resolves to TV-WEB-X264', function () {
	$parser = new ReleaseParser( 'The.Simpsons.QC.S34E05.FRENCH.WEB.H264-BAWLS', 'TV-WEB-SD-X264' );

	expect( $parser->get( 'section' ) )->toBe( 'TV-WEB-X264' );
} );

test( 'Vinyl in the episode title leaves the WEB source intact', function () {
	$parser = new ReleaseParser( 'The.Bidding.Room.S06E07.Vintage.Bear.Signed.Vinyl.and.Swagger.Stick.1080p.WEBRip.x264-CBFM' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'Vintage Bear Signed Vinyl and Swagger Stick' )
		->and( $parser->get( 'season' ) )->toBe( 6 )
		->and( $parser->get( 'episode' ) )->toBe( 7 )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-WEB-HD-X264' );
} );

test( 'Trainer in an episode title keeps the TV classification', function () {
	$parser = new ReleaseParser( 'Die.Wilden.Kerle.2012.S02E04.Team.ohne.Trainer.German.720p.Webrip.x264-TVKiDS', 'TV-WEB-HD-X264' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'Team ohne Trainer' )
		->and( $parser->get( 'flags' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-WEB-HD-X264' );
} );

test( 'Explicit episode markers disambiguate Trainer without a codec', function () {
	$parser = new ReleaseParser( 'Blue.Bloods.S05E09.MUL.Trainer-LETME', 'TV' );

	expect( $parser->get( 'flags' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV' );
} );

test( 'PPC video without a source is identified by its XviD format', function () {
	$parser = new ReleaseParser( 'Miami.Vice.S01E19.XViD.PPC-POCKETEERS', 'TV-XViD' );

	expect( $parser->get( 'source' ) )->toBeNull()
		->and( $parser->get( 'format' ) )->toBe( 'XViD' )
		->and( $parser->get( 'device' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-XViD' );
} );

test( 'PPC video retains the TV section', function () {
	$parser = new ReleaseParser( 'Desperate.Housewives.S01E10.HDTV.XviD.PPC.REPACK-LTV', 'TV-XViD' );

	expect( $parser->get( 'device' ) )->toBeNull()
		->and( $parser->get( 'title_extra' ) )->toBeNull()
		->and( $parser->get( 'source' ) )->toBe( 'HDTV' )
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-XViD' );
} );

test( 'TV #7 - Whole season without episode', function () {
	$parser = new ReleaseParser( 'Riverdale.US.S05.PROPER.FRENCH.WEB.x264-STRINGERBELL', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( 'Riverdale' )
		->and( $parser->get( 'group' ) )->toBe( 'STRINGERBELL' )
		->and( $parser->get( 'season' ) )->toBe( 5 )
		->and( $parser->get( 'episode' ) )->toBeNull()
		->and( $parser->get( 'flags' ) )->toBe( [ 'Proper' ] )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'language' ) )->toBe( [ 'fr' => 'French' ] )
		->and( $parser->get( 'country' ) )->toBe( 'US' )
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-WEB-X264' );
} );

test( 'TV #8 - Episode is 0 (needs dirfix but works)', function () {
	$parser = new ReleaseParser( '72.Cutest.Animals.S01E0.German.DL.Doku.1080p.WEB.x264-BiGiNT', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( '72 Cutest Animals' )
		->and( $parser->get( 'group' ) )->toBe( 'BiGiNT' )
		->and( $parser->get( 'season' ) )->toBe( 1 )
		->and( $parser->get( 'episode' ) )->toBe( '0' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Docu' ] )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German', 'multi' => 'Multilingual' ] )
		->and( $parser->get( 'type' ) )->toBe( 'TV' );
} );

test( 'TV #9 - P2P with multi Audio and no extra title', function () {
	$parser = new ReleaseParser( 'Gilmore.Girls.S05E01.720p.WEB-DL.AAC2.0.H.264-tK', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( 'Gilmore Girls' )
		->and( $parser->get( 'title_extra' ) )->toBeNull()
		->and( $parser->get( 'group' ) )->toBe( 'tK' )
		->and( $parser->get( 'season' ) )->toBe( 5 )
		->and( $parser->get( 'episode' ) )->toBe( 1 )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'format' ) )->toBe( 'h264' )
		->and( $parser->get( 'resolution' ) )->toBe( '720p' )
		->and( $parser->get( 'audio' ) )->toBe( [ 'AAC', '2.0' ] )
		->and( $parser->get( 'type' ) )->toBe( 'TV' );
} );

test( 'TV #10 - Year before Season + Episode', function () {
	$parser = new ReleaseParser( 'Halo.2022.S01E06.POLISH.720p.WEB.H264-A4O', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( 'Halo' )
		->and( $parser->get( 'group' ) )->toBe( 'A4O' )
		->and( $parser->get( 'year' ) )->toBe( 2022 )
		->and( $parser->get( 'season' ) )->toBe( 1 )
		->and( $parser->get( 'episode' ) )->toBe( 6 )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'format' ) )->toBe( 'h264' )
		->and( $parser->get( 'resolution' ) )->toBe( '720p' )
		->and( $parser->get( 'language' ) )->toBe( [ 'pl' => 'Polish' ] )
		->and( $parser->get( 'type' ) )->toBe( 'TV' );
} );

test( 'TV #11 - Multiple lang in wrong format', function () {
	$parser = new ReleaseParser( 'New.Amsterdam.2018.2x12.14.Anni.2.Mesi.8.Giorni.ITA-ENG.1080p.WEBMux.x264-NovaRi', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( 'New Amsterdam' )
		->and( $parser->get( 'title_extra' ) )->toBe( '14 Anni 2 Mesi 8 Giorni' )
		->and( $parser->get( 'group' ) )->toBe( 'NovaRi' )
		->and( $parser->get( 'year' ) )->toBe( 2018 )
		->and( $parser->get( 'season' ) )->toBe( 2 )
		->and( $parser->get( 'episode' ) )->toBe( 12 )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'language' ) )->toBe( [ 'en' => 'English', 'it' => 'Italian' ] )
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( (string) $parser )->toContain( 'Language: English, Italian' );
} );

test( 'TV - Episode title without a language or group', function () {
	$parser = new ReleaseParser( 'New.Amsterdam.2018.S02E13.In.the.Graveyard.1080p.AMZN.Webrip.x265.10bit.EAC3.5.1.JBENTTAoE', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( 'New Amsterdam' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'In the Graveyard' )
		->and( $parser->get( 'group' ) )->toBe( 'NOGRP' )
		->and( $parser->get( 'year' ) )->toBe( 2018 )
		->and( $parser->get( 'season' ) )->toBe( 2 )
		->and( $parser->get( 'episode' ) )->toBe( 13 )
		->and( $parser->get( 'source' ) )->toBe( 'Amazon' )
		->and( $parser->get( 'format' ) )->toBe( 'x265' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'audio' ) )->toBe( [ '10BIT', 'EAC3', '5.1' ] )
		->and( $parser->get( 'language' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-WEB-HD-X265' );
} );

test( 'TV #12 - rls with comma', function () {
	$parser = new ReleaseParser( 'New.Amsterdam.2018.S02E12.14.Years,.2.Months,.8.Days.1080p.AMZN.Webrip.x265.10bit.EAC3.5.1.JBENTTAoE', 'tv' );

	expect( $parser->get( 'title' ) )->toBe( 'New Amsterdam' )
		->and( $parser->get( 'title_extra' ) )->toBe( '14 Years 2 Months 8 Days' )
		->and( $parser->get( 'group' ) )->toBe( 'NOGRP' )
		->and( $parser->get( 'year' ) )->toBe( 2018 )
		->and( $parser->get( 'season' ) )->toBe( 2 )
		->and( $parser->get( 'episode' ) )->toBe( 12 )
		->and( $parser->get( 'source' ) )->toBe( 'Amazon' )
		->and( $parser->get( 'format' ) )->toBe( 'x265' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'audio' ) )->toBe( [ '10BIT', 'EAC3', '5.1' ] )
		->and( $parser->get( 'type' ) )->toBe( 'TV' );
} );

test( 'TV #13 - Complete Disc instead of episode', function () {
	$parser = new ReleaseParser( 'Tulsa.King.S01D03.German.ML.COMPLETE.PAL.DVD9-NAiB', 'DVDR' );

	expect( $parser->get( 'title' ) )->toBe( 'Tulsa King' )
		->and( $parser->get( 'group' ) )->toBe( 'NAiB' )
		->and( $parser->get( 'season' ) )->toBe( 1 )
		->and( $parser->get( 'episode' ) )->toBeNull()
		->and( $parser->get( 'disc' ) )->toBe( 3 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Complete' ] )
		->and( $parser->get( 'format' ) )->toBe( 'DVDR' )
		->and( $parser->get( 'resolution' ) )->toBe( 'PAL' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German', 'multi' => 'Multilingual' ] )
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-DVDR' );
} );

test( 'TV #14 - Episode pattern at beginning of release name', function () {
	$parser = new ReleaseParser( '4x4.Ule.ja.Umber.Autoga.Colombias.S01E09.EE.1080p.WEB.h264-EMX', 'PRE' );

	expect( $parser->get( 'title' ) )->toBe( '4x4 Ule ja Umber Autoga Colombias' )
		->and( $parser->get( 'group' ) )->toBe( 'EMX' )
		->and( $parser->get( 'season' ) )->toBe( 1 )
		->and( $parser->get( 'episode' ) )->toBe( 9 )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'format' ) )->toBe( 'h264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'language' ) )->toBe( [ 'et' => 'Estonian' ] )
		->and( $parser->get( 'type' ) )->toBe( 'TV' );
} );

test( 'TV #15 - Docu with episode', function () {
	$parser = new ReleaseParser( 'Speer.Et.Hitler.L.Architecte.Du.Diable.E03.FINAL.DOC.FRENCH.PDTV.XViD-BAWLS', 'tv-xvid' );

	expect( $parser->get( 'title' ) )->toBe( 'Speer Et Hitler L Architecte Du Diable' )
		->and( $parser->get( 'group' ) )->toBe( 'BAWLS' )
		->and( $parser->get( 'episode' ) )->toBe( 3 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Docu', 'Final' ] )
		->and( $parser->get( 'source' ) )->toBe( 'PDTV' )
		->and( $parser->get( 'format' ) )->toBe( 'XViD' )
		->and( $parser->get( 'language' ) )->toBe( [ 'fr' => 'French' ] )
		->and( $parser->get( 'type' ) )->toBe( 'TV' );
} );

test( 'TV #16 - French season and flags', function () {
	$parser = new ReleaseParser( 'Friends.Saison5.Episode5-8.vo.subtitlefrench.DVDRIP.DivX-RoToTo', 'NDS' );

	expect( $parser->get( 'title' ) )->toBe( 'Friends' )
		->and( $parser->get( 'group' ) )->toBe( 'RoToTo' )
		->and( $parser->get( 'season' ) )->toBe( 5 )
		->and( $parser->get( 'episode' ) )->toBe( '5-8' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Subbed' ] )
		->and( $parser->get( 'source' ) )->toBe( 'DVDRip' )
		->and( $parser->get( 'format' ) )->toBe( 'DiVX' )
		->and( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-XViD' );
} );

test( 'TV #17 - Multiple episodes: 01-02', function () {
	$parser = new ReleaseParser( 'The.Last.Frontier.2025.S01E01-E02.1080p.WEB.H264-ETHEL', 'TV' );

	expect( $parser->get( 'title' ) )->toBe( 'The Last Frontier' )
		->and( $parser->get( 'group' ) )->toBe( 'ETHEL' )
		->and( $parser->get( 'year' ) )->toBe( 2025 )
		->and( $parser->get( 'season' ) )->toBe( 1 )
		->and( $parser->get( 'episode' ) )->toBe( '01-02' )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'format' ) )->toBe( 'h264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'type' ) )->toBe( 'TV' );
} );

test( 'TV #18 - Numeric title without an episode number', function () {
	$parser = new ReleaseParser( 'Show.S01.1.1080p.WEB-GRP', 'tv' );

	expect( $parser->get( 'episode' ) )->toBeNull()
		->and( $parser->get( 'title_extra' ) )->toBe( '1' );
} );

test( 'TV #19 - Language immediately before a group with brackets', function () {
	$parser = new ReleaseParser( 'Show.S01E01.German-PiRaTeS[TGx]', 'tv' );

	expect( $parser->get( 'group' ) )->toBe( 'PiRaTeS[TGx]' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] );
} );

test( 'Numeric title after a single episode number', function () {
	$parser = new ReleaseParser( 'Flog.It.S12E24.7.HDTV.x264-NO-NORiTE', 'TV-HD-X264' );

	expect( $parser->get( 'episode' ) )->toBe( 24 )
		->and( $parser->get( 'title_extra' ) )->toBe( '7' );
} );

test( 'A dot in the group name does not match a letter in the title', function () {
	// Synthetic boundary case. No matching TV release found in PreDB.
	$parser = new ReleaseParser( 'Show.S01E01.German.Ordinary.1080p-O.dinary', 'tv' );

	expect( $parser->get( 'language' ) )->toBeNull()
		->and( $parser->get( 'group' ) )->toBe( 'O.dinary' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'German Ordinary' );
} );

test( 'TV #20 - A numbered season on a complete NTSC disc stays TV', function () {
	$parser = new ReleaseParser( 'Friends.Season.02.Disc.03.NTSC.COMPLETE.iNTERNAL.MSD-DVDR', 'TV-DVDR' );

	expect( $parser->get( 'season' ) )->toBe( 2 )
		->and( $parser->get( 'format' ) )->toBe( 'DVDR' )
		->and( $parser->get( 'type' ) )->toBe( 'TV' );
} );

test( 'TV #21 - Title with hyphens wrongully parsed to MusicVideo', function () {
	$parser = new ReleaseParser( 'Saint-Pierre.S01E10.FiNAL.FRENCH.720p.WEB.H264-HEADER', 'TV' );

	expect( $parser->get( 'title' ) )->toBe( 'Saint-Pierre' )
		->and( $parser->get( 'season' ) )->toBe( 1 )
		->and( $parser->get( 'episode' ) )->toBe( 10 )
		->and( $parser->get( 'format' ) )->toBe( 'h264' )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'resolution' ) )->toBe( '720p' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Final' ] )
		->and( $parser->get( 'language' ) )->toBe( [ 'fr' => 'French' ] )
		->and( $parser->get( 'type' ) )->toBe( 'TV' );
} );

test( 'TV #22 - Dated HDTV show without a season or episode', function () {
	$parser = new ReleaseParser( 'Jimmy.Kimmel.2016.05.10.Russell.Crowe.720p.HDTV.x264-CROOKS', 'TV-HD-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'title' ) )->toBe( 'Jimmy Kimmel' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Russell Crowe' );
} );

test( 'Complete Blu-ray disc gets a TV disc section', function () {
	$parser = new ReleaseParser( 'Torchwood.S02.D03.COMPLETE.BLURAY-MSD' );

	expect( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-BLURAY' );
} );

test( 'WEB HD without a supported section codec falls back to TV-HD', function () {
	$parser = new ReleaseParser( 'The.Kardashians.S08E04.POLISH.2160p.WEB.VP9-FLAME' );

	expect( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-HD' );
} );

test( 'An NHL episode containing vs remains TV', function () {
	$parser = new ReleaseParser( 'NHL.S01E03.vs.iNTERNAL.XViD-RAS', 'TV-XViD' );

	expect( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-XViD' );
} );

test( 'A hyphenated series title and episode metadata do not form a group', function () {
	$parser = new ReleaseParser( 'The.Baby-Sitters.Club.2020.S01E02.DUTCH.1080p.WEB', 'TV-HD' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' )
		->and( $parser->get( 'title' ) )->toBe( 'The Baby-Sitters Club' )
		->and( $parser->get( 'season' ) )->toBe( 1 )
		->and( $parser->get( 'episode' ) )->toBe( 2 )
		->and( $parser->get( 'language' ) )->toBe( [ 'nl' => 'Dutch' ] );
} );

test( 'A single zero is a numeric group name', function () {
	$parser = new ReleaseParser( 'Supernanny.S04E02.PDTV.XviD-0', 'TV-XViD' );

	expect( $parser->get( 'group' ) )->toBe( '0' );
} );

test( 'A long alphanumeric group is preserved in full', function () {
	$parser = new ReleaseParser( 'The.Curse.2023.S01E09.2160p.WEB.H265-TheNurseHasACurseThatSheCanOnlyConverseInReverseItsTheWorst', 'TV-WEB-HD-X265' );

	expect( $parser->get( 'group' ) )->toBe( 'TheNurseHasACurseThatSheCanOnlyConverseInReverseItsTheWorst' );
} );

test( 'A Formula 1 documentary series is TV', function () {
	$parser = new ReleaseParser( 'Formula.1.Drive.to.Survive.S03E01.1080p.WEB.H264-WHOSNEXT', 'TV-WEB-HD-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-WEB-HD-X264' );
} );

test( 'A year in the Glory series is not an event number', function () {
	$parser = new ReleaseParser( 'Glory.2026.S01E01.1080p.WEB.h264-EDITH', 'TV-WEB-HD-X264' );

	expect( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'TV-WEB-HD-X264' );
} );

test( 'A Top Gear special about the Winter Olympics is not an event', function () {
	$parser = new ReleaseParser( 'Top.Gear.Winter.Olympics.WS.PDTV.XviD-GOTHiC', 'TV-XViD' );

	expect( $parser->get( 'type' ) )->not->toBe( 'Sports' )
		->and( $parser->get( 'section' ) )->not->toBe( 'SPORTS' );
} );

test( 'A boxing documentary keeps the matchup and the DOCU section', function () {
	$parser = new ReleaseParser( 'Boxen.Schwergewicht.2011.12.03.Robert.Helenius.vs.Dereck.Chisora.GERMAN.DOKU.WS.HDTV.720p.x264-SiTiN', 'DOCU' );

	expect( $parser->get( 'type' ) )->toBe( 'TV' )
		->and( $parser->get( 'section' ) )->toBe( 'DOCU' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Robert Helenius vs. Dereck Chisora' )
		->and( $parser->isType( 'sports' ) )->toBeFalse();
} );
