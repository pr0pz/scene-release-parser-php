<?php

use ReleaseParser\ReleaseParser;
use ReleaseParser\ReleasePatterns;

require __DIR__ . '/../../vendor/autoload.php';

// Exercise the existing parser reuse fixture even where Pest 5 cannot run.
$parser = new ReleaseParser( 'Casino.Inc-iND', 'MP3' );
if ( !class_exists( ReleasePatterns::class ) || $parser->get( 'type' ) !== 'Music'
    || $parser->get( 'section' ) !== 'MP3' || $parser->get( 'group' ) !== 'iND' )
    throw new RuntimeException( 'Composer autoload or music parsing failed.' );

$parser->parse( 'Deadwind.S01E01.German.1080p.WEB.x264.iNTERNAL-BiGiNT' );
if ( $parser->get( 'episode' ) !== 1 || $parser->get( 'resolution' ) !== '1080p' )
    throw new RuntimeException( 'Parser reuse failed.' );
