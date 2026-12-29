<?php

use ReleaseParser\ReleaseParser;

test( 'eBook #1 - Basic with title and title extra', function () {
	$parser = new ReleaseParser( 'IDW.-.Witch.And.Wizard.Battle.For.Shadowland.2012.Hybrid.Comic.eBook-BitBook', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'IDW' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Witch And Wizard Battle For Shadowland' )
		->and( $parser->get( 'group' ) )->toBe( 'BitBook' )
		->and( $parser->get( 'year' ) )->toBe( 2012 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Comic' ] )
		->and( $parser->get( 'format' ) )->toBe( 'Hybrid' )
		->and( $parser->get( 'type' ) )->toBe( 'eBook' )
		->and( $parser->get( 'section' ) )->toBe( 'EBOOK' );
} );

test( 'eBook #2 - Newspaper with date (09.28.2021) = 28.09.2021 (reformatted)', function () {
	$parser = new ReleaseParser( 'La.Gazzetta.Dello.Sport.09.28.2021.iTALiAN.RETAiL.eBook-DiVER', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'La Gazzetta Dello Sport' )
		->and( $parser->get( 'group' ) )->toBe( 'DiVER' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '28.09.2021' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Retail' ] )
		->and( $parser->get( 'language' ) )->toBe( [ 'it' => 'Italian' ] )
		->and( $parser->get( 'type' ) )->toBe( 'eBook' );
} );

test( 'eBook #3 - Magazine with monthname and year (September 20201)', function () {
	$parser = new ReleaseParser( 'Scootering.September.2021.HYBRiD.MAGAZiNE.eBook-PAPERCLiPS', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'Scootering' )
		->and( $parser->get( 'group' ) )->toBe( 'PAPERCLiPS' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '01.09.2021' )
		->and( array_values( $parser->get( 'flags' ) ) )->toBe( [ 'Magazine' ] )
		->and( $parser->get( 'format' ) )->toBe( 'Hybrid' )
		->and( $parser->get( 'type' ) )->toBe( 'eBook' );
} );

test( 'eBook #4 - Comic with title, title_extra and issue number (No.04)', function () {
	$parser = new ReleaseParser( 'Viper.Comics.-.Ichabod.Jones.Monster.Hunter.No.04.2012.Hybrid.Comic.eBook-BitBook', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'Viper Comics' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Ichabod Jones Monster Hunter' )
		->and( $parser->get( 'group' ) )->toBe( 'BitBook' )
		->and( $parser->get( 'year' ) )->toBe( 2012 )
		->and( $parser->get( 'episode' ) )->toBe( 4 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Comic' ] )
		->and( $parser->get( 'format' ) )->toBe( 'Hybrid' )
		->and( $parser->get( 'type' ) )->toBe( 'eBook' );
} );

test( 'eBook #5 - Basic magazine with issue number (No.314)', function () {
	$parser = new ReleaseParser( 'EDGE.No.314.2018.HYBRiD.MAGAZiNE.eBook-PAPERCLiPS', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'EDGE' )
		->and( $parser->get( 'group' ) )->toBe( 'PAPERCLiPS' )
		->and( $parser->get( 'year' ) )->toBe( 2018 )
		->and( $parser->get( 'episode' ) )->toBe( 314 )
		->and( array_values( $parser->get( 'flags' ) ) )->toBe( [ 'Magazine' ] )
		->and( $parser->get( 'format' ) )->toBe( 'Hybrid' )
		->and( $parser->get( 'type' ) )->toBe( 'eBook' );
} );

test( 'eBook #6 - Other version of issue number (N119)', function () {
	$parser = new ReleaseParser( 'Prog.N119.2021.RETAiL.MAGAZiNE.eBook-PRiNTER', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'Prog' )
		->and( $parser->get( 'group' ) )->toBe( 'PRiNTER' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'episode' ) )->toBe( 119 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Magazine', 'Retail' ] )
		->and( $parser->get( 'type' ) )->toBe( 'eBook' );
} );

test( 'eBook #7 - Other version of issue number (Band)', function () {
	$parser = new ReleaseParser( 'Die.Enwor.Saga.Band.05.-.Das.Schwarze.Schiff.German.Ebook-Elements', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'Die Enwor Saga' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Das Schwarze Schiff' )
		->and( $parser->get( 'group' ) )->toBe( 'Elements' )
		->and( $parser->get( 'episode' ) )->toBe( 5 )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'eBook' );
} );

test( 'eBook #8 - Other version of issue number (Issue)', function () {
	$parser = new ReleaseParser( 'The.Amazing.Spiderman.Issue.501.January.2004.Comic.eBook-Dementia', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'The Amazing Spiderman' )
		->and( $parser->get( 'group' ) )->toBe( 'Dementia' )
		->and( $parser->get( 'year' ) )->toBe( 2004 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '01.01.2004' )
		->and( $parser->get( 'episode' ) )->toBe( 501 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Comic' ] )
		->and( $parser->get( 'type' ) )->toBe( 'eBook' );
} );

test( 'eBook #9 - Other version of issue number', function () {
	$parser = new ReleaseParser( 'Simpsons.Comics.Ausgabe.15.Januar.1998.German.Comic.eBook-HS', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'Simpsons Comics' )
		->and( $parser->get( 'group' ) )->toBe( 'HS' )
		->and( $parser->get( 'year' ) )->toBe( 1998 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '01.01.1998' )
		->and( $parser->get( 'episode' ) )->toBe( 15 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Comic' ] )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'eBook' );
} );

test( 'eBook #10 - title + title_extra + special date formatting (15 Januar 2004)', function () {
	$parser = new ReleaseParser( 'Concorde.-.Die.Traumer.15.Januar.2004.Presseheft.German.Ebook-Elements', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'Concorde' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Die Traumer' )
		->and( $parser->get( 'group' ) )->toBe( 'Elements' )
		->and( $parser->get( 'year' ) )->toBe( 2004 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '15.01.2004' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'eBook' );
} );

test( 'eBook #11 - Basic book with author and book title', function () {
	$parser = new ReleaseParser( 'Gerd.Postel.-.Gestaendnisse.Eines.Falschen.Doktors.German.Ebook-Elements', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'Gerd Postel' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Gestaendnisse Eines Falschen Doktors' )
		->and( $parser->get( 'group' ) )->toBe( 'Elements' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'eBook' );
} );

test( 'eBook #12 - Issue is 0', function () {
	$parser = new ReleaseParser( 'IDW.-.Machete.No.0.2010.Hybrid.Comic.eBook-BitBook', 'ebook' );

	expect( $parser->get( 'title' ) )->toBe( 'IDW' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Machete' )
		->and( $parser->get( 'group' ) )->toBe( 'BitBook' )
		->and( $parser->get( 'year' ) )->toBe( 2010 )
		->and( $parser->get( 'episode' ) )->toBe( '0' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Comic' ] )
		->and( $parser->get( 'format' ) )->toBe( 'Hybrid' )
		->and( $parser->get( 'type' ) )->toBe( 'eBook' );
} );

test( 'An explicit ebook tag takes precedence over a bookware provider', function () {
	$parser = new ReleaseParser( 'Syngress.BizTalk.Server.2000.EBook-JGT', 'EBOOK' );

	expect( $parser->get( 'type' ) )->toBe( 'eBook' )
		->and( $parser->get( 'section' ) )->toBe( 'EBOOK' );
} );

test( 'A long group with exactly four parts is preserved', function () {
	$parser = new ReleaseParser( 'Tageszeitung.TAZ.06.Maerz.2010.German.Retail.Ebook-Elements_only_for_PVT', 'EBOOK' );

	expect( $parser->get( 'group' ) )->toBe( 'Elements_only_for_PVT' );
} );

test( 'Adjacent separators do not add an empty group part', function () {
	// Synthetic variant. No matching four-part eBook group with a double underscore in PreDB.
	$parser = new ReleaseParser( 'Tageszeitung.TAZ.06.Maerz.2010.German.Retail.Ebook-Elements__only_for_PVT', 'EBOOK' );

	expect( $parser->get( 'group' ) )->toBe( 'Elements__only_for_PVT' );
} );
