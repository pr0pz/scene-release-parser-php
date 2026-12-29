<?php

use ReleaseParser\ReleaseParser;

test( 'Bookware #1', function () {
	$parser = new ReleaseParser( 'PluralSight.Microsoft.Azure.Network.Engineer-secure.And.Monitor.Networks.Bookware-KNiSO', '0day' );

	expect( $parser->get( 'title' ) )->toBe( 'Microsoft Azure Network Engineer-secure And Monitor Networks' )
		->and( $parser->get( 'group' ) )->toBe( 'KNiSO' )
		->and( $parser->get( 'source' ) )->toBe( 'PluralSight' )
		->and( $parser->get( 'type' ) )->toBe( 'Bookware' )
		->and( $parser->get( 'section' ) )->toBe( 'BOOKWARE-0DAY' );
} );

test( 'Bookware #2 - With language', function () {
	$parser = new ReleaseParser( 'UDEMY.Desarrollando.el.Sistema.SysCarteleria.v2.Visual.FoxPro.SPANISH.BOOKWARE-iLEARN', 'PRE' );

	expect( $parser->get( 'title' ) )->toBe( 'Desarrollando el Sistema SysCarteleria v2 Visual FoxPro' )
		->and( $parser->get( 'group' ) )->toBe( 'iLEARN' )
		->and( $parser->get( 'source' ) )->toBe( 'Udemy' )
		->and( $parser->get( 'language' ) )->toBe( [ 'es' => 'Spanish' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Bookware' );
} );

test( 'Repeated It in a course title is not an Italian language tag', function () {
	$parser = new ReleaseParser( 'KelbyOne.Light.It.Shoot.It.Retouch.It.BOOKWARE-iNKiSO', 'BOOKWARE' );

	expect( $parser->get( 'title' ) )->toBe( 'Light It Shoot It Retouch It' )
		->and( $parser->get( 'language' ) )->toBeNull();
} );

test( 'Only the language tag after the course title is removed', function () {
	$parser = new ReleaseParser( 'Udemy.Excel.in.Hindi.Zero.Expert.HINDI.BOOKWARE-BOOKTIME', 'BOOKWARE' );

	expect( $parser->get( 'title' ) )->toBe( 'Excel in Hindi Zero Expert' )
		->and( $parser->get( 'language' ) )->toBe( [ 'hi' => 'Hindi' ] );
} );

test( 'A language repeated in the course name is part of the title', function () {
	$parser = new ReleaseParser( 'UDEMY.Danish.Course.Learn.Beginners.Danish.18.Hours.of.Danish.BOOKWARE-iLEARN', 'BOOKWARE' );

	expect( $parser->get( 'title' ) )->toBe( 'Danish Course Learn Beginners Danish 18 Hours of Danish' )
		->and( $parser->get( 'language' ) )->toBeNull();
} );

test( 'A language suffix after C++ preserves the course title', function () {
	$parser = new ReleaseParser( 'La.Formation.Initiation.A.La.Programmation.En.C++.FRENCH-NEWiSO', 'BOOKWARE' );

	expect( $parser->get( 'title' ) )->toBe( 'Initiation A La Programmation En C++' )
		->and( $parser->get( 'language' ) )->toBe( [ 'fr' => 'French' ] );
} );

test( 'A word before the language tag cannot become a subtitle flag', function () {
	$parser = new ReleaseParser( 'UDEMY_MENTE_EMPRENDEDORA_SUBLIMINAL_SPANISH_TUTORIAL-COMPRISED', 'BOOKWARE' );

	expect( $parser->get( 'title' ) )->toBe( 'Mente Emprendedora Subliminal' )
		->and( $parser->get( 'language' ) )->toBe( [ 'es' => 'Spanish' ] );
} );

test( 'A language before the retail year belongs to the metadata', function () {
	$parser = new ReleaseParser( 'Chip.Foto.Video.Digital.Special.-.Digitale.Fotos.German.2004.Retail.Bookware-Elements', 'BOOKWARE' );

	expect( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] );
} );

test( 'Bookware #3 - With version (update)', function () {
	$parser = new ReleaseParser( 'PluralSight.Angular.Getting.Started.UPDATED.20220706.Bookware-KNiSO', 'PRE' );

	expect( $parser->get( 'title' ) )->toBe( 'Angular Getting Started' )
		->and( $parser->get( 'group' ) )->toBe( 'KNiSO' )
		->and( $parser->get( 'source' ) )->toBe( 'PluralSight' )
		->and( $parser->get( 'version' ) )->toBe( '20220706' )
		->and( $parser->get( 'type' ) )->toBe( 'Bookware' );
} );

test( 'Bookware #4 - Provider prefix without a Bookware tag', function () {
	$parser = new ReleaseParser( 'UDEMY.Introduction.To.PHP-KNiSO' );

	expect( $parser->get( 'source' ) )->toBe( 'Udemy' )
		->and( $parser->get( 'title' ) )->toBe( 'Introduction To PHP' )
		->and( $parser->get( 'type' ) )->toBe( 'Bookware' )
		->and( $parser->get( 'section' ) )->toBe( 'BOOKWARE' );
} );

test( 'A CD source in the Bookware section does not imply a provider prefix', function () {
	$parser = new ReleaseParser( 'Windows.Net.Magazine.Super.CD.Volume.4.June2002-JGTiSO', 'BOOKWARE' );

	expect( $parser->get( 'source' ) )->toBe( 'CD' )
		->and( $parser->get( 'title' ) )->toBe( 'Windows Net' )
		->and( $parser->get( 'type' ) )->toBe( 'Bookware' )
		->and( $parser->get( 'section' ) )->toBe( 'BOOKWARE' );
} );

test( 'A multi-word provider and its separator stay out of the course title', function () {
	$parser = new ReleaseParser( 'The.Great.Courses.Plus.-.Our.Night.Sky.2010.BOOKWARE-LERNSTUF', 'BOOKWARE' );

	expect( $parser->get( 'source' ) )->toBe( 'The.Great.Courses.Plus' )
		->and( $parser->get( 'title' ) )->toBe( 'Our Night Sky 2010' );
} );

test( 'An underscore-separated provider identifies an untagged course', function () {
	$parser = new ReleaseParser( 'EXPANDING_SECURITY_CISSP_8_DOMAINS-iLLiTERATE' );

	expect( $parser->get( 'source' ) )->toBe( 'Expanding_Security' )
		->and( $parser->get( 'title' ) )->toBe( 'CISSP 8 DOMAINS' )
		->and( $parser->get( 'type' ) )->toBe( 'Bookware' );
} );

test( 'A tutorial tag identifies a provider that also occurs as an artist', function () {
	$parser = new ReleaseParser( 'Truefire.Folk.Genre.Study.TUTORiAL-ADSR', 'BOOKWARE' );

	expect( $parser->get( 'source' ) )->toBe( 'Truefire' )
		->and( $parser->get( 'title' ) )->toBe( 'Folk Genre Study' );
} );

test( 'Only trailing flags are removed from an untagged course title', function () {
	$parser = new ReleaseParser( 'Udemy.Blender.to.Unreal.Engine.5.The.Complete.Beginners.Guide.NFOFIX-AG', 'BOOKWARE' );

	expect( $parser->get( 'title' ) )->toBe( 'Blender to Unreal Engine 5 The Complete Beginners Guide' );
} );

test( 'A disc suffix after the tutorial tag stays out of the title', function () {
	$parser = new ReleaseParser( 'Lynda.com.Get.in.the.Mix.with.Logic.Pro.TUTORiAL.DVDR-DYNAMiCS', 'BOOKWARE' );

	expect( $parser->get( 'source' ) )->toBe( 'Lynda.com' )
		->and( $parser->get( 'title' ) )->toBe( 'Get in the Mix with Logic Pro' );
} );

test( 'A separated update date before the group is a Bookware version', function () {
	$parser = new ReleaseParser( 'Linkedin.Learning.Excel.Weekly.Challenge.UPDATE.2019.06.21-APoLLo', 'BOOKWARE' );

	expect( $parser->get( 'version' ) )->toBe( '2019.06.21' )
		->and( $parser->get( 'title' ) )->toBe( 'Excel Weekly Challenge' );
} );

test( 'A named update month stays out of the course title', function () {
	$parser = new ReleaseParser( 'Linkedin.Learning.-.JMeter.Performance.And.Load.Testing.UPDATED.January.2026.BOOKWARE-LERNSTUF', 'BOOKWARE' );

	expect( $parser->get( 'version' ) )->toBe( 'January.2026' )
		->and( $parser->get( 'title' ) )->toBe( 'JMeter Performance And Load Testing' );
} );
