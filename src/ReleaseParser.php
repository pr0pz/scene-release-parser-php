<?php
namespace ReleaseParser;

use DateTime;
use Exception;

/**
 * ReleaseParser - A library for parsing scene release names.
 *
 * @package ReleaseParser
 * @author Wellington Estevo
 * @version 1.11.0
 */

class ReleaseParser extends ReleasePatterns
{
	private bool $recheckFlags = false;

	public array $data = [
		'release'		=> null, // Original rls name
		'title'			=> null, // First part of title
		'title_extra'	=> null, // Second part of title (optional) like Name of track/book/xxx etc.
		'group'			=> null,
		'year'			=> null,
		'date'			=> null,
		'season'		=> null, // For TV rls
		'episode'		=> null, // For TV/Audiobook/Ebook (issue) rls
		'disc'			=> null, // For complete disc releases
		'flags'			=> null, // Misc rls name flags
		'source'		=> null,
		'format'		=> null, // Rls format/encoding
		'resolution'	=> null, // For Video rls
		'audio'			=> null, // For Video rls
		'device'		=> null, // For Software/Game rls
		'os'			=> null, // For Software/Game rls
		'version'		=> null, // For Software/Game rls
		'language'		=> null, // Array with language code as key and name as value (in english)
		'country'		=> null, // Release country
		'type'			=> null,
		'section'		=> null, // PreDB section
	];

	public function __construct( string $release = '', string $section = '' )
	{
		if ( empty( $release )) return;
		$this->parse( $release, $section );
	}

	public function parse( string $releaseName = '', string $section = '' ): ReleaseParser
	{
		if ( empty( $releaseName ) ) return $this;
		$this->resetVars();
		$this->recheckFlags = false;
		$this->set( 'release', $releaseName );

		// The parsing order DOES MATTER!
		$this->parseGroup();
		$this->parseFlags();			// Misc rls name flags
		$this->parseOs();				// For Software/Game rls: Operating System
		$this->parseDevice();			// For Software/Game rls: Device (like console)
		$this->parseVersion();			// For Software/Game rls: Version
		$this->parseSeason();			// For TV rls: Season
		$this->parseEpisode();			// For TV/Audiobook/Ebook (issue) rls: Episode
		$this->parseDate();
		$this->parseYear();
		$this->parseFormat();			// Rls format/encoding
		$this->parseSource();
		$this->parseResolution();		// For Video rls: Resolution (720, 1080p...)
		$this->parseAudio();			// For Video rls: Audio format
		$this->parseLanguage();			// Array with language code as key and name as value (in english)

		// Only flags with metadata placeholders can change on the second pass.
		if ( $this->recheckFlags )
		{
			$flags = $this->get( 'flags' );
			$this->parseFlags();
			if ( $flags !== $this->get( 'flags' ) ) $this->parseLanguage();
		}

		// Normalize legacy hints before using them as type or section fallbacks.
		$section = match ( strtoupper( $section ) ) {
			'0DAY' => 'APPS-0DAY',
			'TV-WEB-SD-X264' => 'TV-WEB-X264',
			default => $section,
		};
		$this->parseType( $section );
		if ( $this->get( 'type' ) === 'Music' )
		{
			$this->parseMusicDate();
			$this->cleanupMusicAudio();
		}

		$this->parseTitle();			// Title and extra title
		$this->parseCountry();			// Parses Release country
		$this->cleanupAttributes();		// Clean up unneeded and falsely parsed attributes
		$this->set( 'section', $this->parseSection( $section ) );
		return $this;
	}

	private function resetVars(): void
	{
		foreach( $this->data as $key => $value )
			$this->data[ $key ] = null;
	}

	/**
	 * Format the parsed attributes with labels specific to the release type.
	 */
	public function __toString(): string
	{
		$classToString = '';
		$type = strtolower( $this->get( 'type' ) ?? '' );

		// Loop all values and put together the stringified class
		foreach( $this->getAll() as $information => $informationValue )
		{
			// Skip original release name and debug
			if ( $information === 'release' || $information === 'debug' ) continue;

			// Rename var title based on attributes
			if ( !empty( $this->get( 'title_extra' ) ) )
			{
				if ( $information === 'title' )
				{
					$information = match ( $type ) {
						'ebook' => 'Author',
						'abook' => $this->has( 'season' ) && $this->has( 'episode' ) ? 'Series' : 'Author',
						'music', 'musicvideo' => 'Artist',
						'tv', 'anime' => 'Show',
						'xxx' => 'Publisher',
						default => 'Name',
					};
				}
				else if ( $information === 'title_extra' )
				{
					$information = match ( true ) {
						$this->hasAttribute( [ 'CD Single', 'Web Single', 'VLS' ], 'source' ) => 'Song',
						$this->hasAttribute( [ 'CD Album', 'Vinyl', 'LP' ], 'source' ) => 'Album',
						$this->hasAttribute( [ 'EP', 'CD EP' ], 'source' ) => 'EP',
						default => 'Title',
					};
				}
			}
			else
			{
				// Sports without extra title
				if ( $type === 'sports' && $information === 'title' )
					$information = 'Name';
			}

			// Set ebook episode to Issue
			if ( $type === 'ebook' && $information === 'episode' )
				$information = 'Issue';

			// Value set?
			if ( isset( $informationValue ) )
			{
				// Some attributes can have more then one value.
				// So put them together in this var.
				$values = '';

				// Date (DateTime) is the only obect,
				// So we have to handle it differently.
				if ( $informationValue instanceof DateTime )
				{
					$values = $informationValue->format( 'd.m.Y' );
				}
				// Only loop of it's not a DateTime object
				else
				{
					$values = is_array( $informationValue ) ? $values . implode( ', ', $informationValue ) : $informationValue;
				}

				// Separate every information type with a slash
				if ( !empty( $classToString ) )
					$classToString .= ' / ';

				$classToString .= ucfirst( $information ) . ': ' . $values;
			}
		}

		return $classToString;
	}

	/**
	 * @return array<string, string|int|DateTime|array|null> All fields, including unset values.
	 */
	public function __debugInfo(): array
	{
		return $this->getAll() ?: [];
	}

	private function parseLanguage(): void
	{
		$languageCodes = [];
		$release = $this->get( 'release' );

		// In match titles, phrases like "Octavos.De.Final" precede the language tags.
		$versus = stripos( $release, '.vs.' );
		if ( $versus !== false && $this->isType( 'sports' ) )
			$release = substr( $release, $versus );

		// Skip the individual language checks when no tag is present.
		static $languageTag;
		if ( !isset( $languageTag ) )
		{
			$aliases = [];
			foreach ( self::LANGUAGES as $names )
				$aliases[] = implode( '|', (array) $names );

			$languageTag = '/[._(-](?:' . implode( '|', $aliases ) . ')[._)-]/i';
		}
		if ( !preg_match( $languageTag, $release ) ) return;

		$regexPattern = $this->cleanupPattern( $release, self::REGEX_LANGUAGE, [ 'audio', 'device', 'flags', 'format', 'group', 'os', 'resolution', 'source', 'year' ] );

		// Loop all languages
		foreach ( self::LANGUAGES as $languageCodeKey => $languageName )
		{
			foreach ( (array) $languageName as $name )
			{
				// Check the tag before building a release-specific regex.
				if ( !preg_match( '/[._(-]' . $name . '[._)-]/i', $release ) ) continue;

				$regex = str_replace( '%language_pattern%', $name, $regexPattern );
				if ( preg_match( $regex, $release ) )
					$languageCodes[] = $languageCodeKey;
			}
		}

		if ( empty( $languageCodes ) ) return;

		$languages = [];
		foreach( $languageCodes as $languageCode )
		{
			// Get language name by language key
			$language = self::LANGUAGES[ $languageCode ];
			// If it's an array, get the first value as language name
			if ( is_array( $language ) )
				$language = self::LANGUAGES[ $languageCode ][0];

			$languages[ $languageCode ] = $language;
		}

		$this->set( 'language', $languages );
	}

	private function parseDate(): void
	{
		// Check for normal date
		preg_match( '/[._(-]' . self::REGEX_DATE . '[._)-]/ix', $this->get('release'), $matches );

		if ( !empty( $matches ) )
		{
			// Formats: 21.09.16 (default) / 16.09.2021 / 2021.09.16 / 09.16.2021
			// Preserve leading zeroes until we know which component is the year.
			[, $year, $month, $day] = $matches;

			// On older Mvid releases the format is year last.
			if ( preg_match( self::REGEX_DATE_MUSIC, $this->get('release') ) )
			{
				$temp = $year;
				$year = $day;
				$day = $temp;
			}

			// 4 digits day (= year) would change the vars.
			if ( strlen( $day ) == 4 )
			{
				$temp = $year;
				$year = $day;
				$day = $temp;
			}

			// Month > 12 means we swap day and month (16.09.2021)
			// What if day and month are <= 12?
			// Then it's not possible to get the right order, so date could be wrong.
			if ( $month > 12 )
			{
				$temp = $day;
				$day = $month;
				$month = $temp;
			}

			// 2 digits year has to be converted to 4 digits year
			// https://www.php.net/manual/en/datetime.createfromformat.php (y)
			if ( strlen( $year ) == 2 )
			{
				$yearNew = 0;
				try
				{
					$yearNew = DateTime::createFromFormat( 'y', $year );
				}
				catch ( Exception $e )
				{
					trigger_error( 'Datetime Error (Year): ' . $year . ' / rls: ' . $this->get('release') );
				}

				// If DateTime was created succesfully, just get the 4 digit year
				if ( !empty( $yearNew ) )
					$year = $yearNew->format( 'Y' );
			}
		}
		else
		{
			// Cleanup release name for better matching
			$releaseNameCleaned = $this->cleanup( $this->get('release'), 'episode' );

			// Put all months together
			$allMonths = implode( '|', self::MONTHS );
			// Set regex pattern
			$regexPattern = str_replace( '%monthname%', $allMonths, self::REGEX_DATE_MONTHNAME );
			// Match day, month and year
			preg_match_all( '/[._-]' . $regexPattern . '[._-]/ix', $releaseNameCleaned, $matches );

			// If match: get last matched value (should be the right one)
			// Day is optional, year is a must have.
			if ( empty( $matches[0] ) ) return;

			$lastResultKey = array_key_last( $matches[0] );

			// Day, default to 1 if no day found
			$day = 1;
			if ( !empty( $matches[1][ $lastResultKey ] ) )
			{
				$day = $matches[1][ $lastResultKey ];
			}
			else if ( !empty( $matches[3][ $lastResultKey ] ) )
			{
				$day = $matches[3][ $lastResultKey ];
			}
			else if ( !empty( $matches[5][ $lastResultKey ] ) )
			{
				$day = $matches[5][ $lastResultKey ];
			}

			// Month
			$month = $matches[2][ $lastResultKey ];

			// Year
			$year = $matches[4][ $lastResultKey ];

			// Check for month name to get right month number
			foreach ( self::MONTHS as $monthNumber => $monthPattern )
			{
				preg_match( '/' . $monthPattern . '/ix', $month, $matches );

				if ( !empty( $matches ) )
				{
					$month = $monthNumber;
					break;
				}
			}
		}

		if ( !checkdate( $month, $day, $year ) ) return;

		try
		{
			// Build date string
			$date = $day . '.' . $month . '.' . $year;
			// Try to create datetime object
			$this->set( 'date', DateTime::createFromFormat( 'd.m.Y', $date ) ?: null );
		}
		catch ( Exception $e )
		{
			// No error handling if it doesn't work.
			trigger_error( 'Datetime Error (Date): ' . $date . ' / rls: ' . $this->get('release') );
		}
	}

	// A later release year can disambiguate a short concert date, including 00.
	private function parseMusicDate(): void
	{
		$year = $this->get( 'year' );
		$release = $this->get( 'release' );
		if ( !is_int( $year ) || preg_match( self::REGEX_DATE_MUSIC, $release ) ) return;

		if ( !preg_match( '/[._-]' . self::REGEX_DATE . '(?=[._-](?:.*-)?' . $year . '-)/', $release, $matches ) ) return;

		[, $first, $second, $third] = $matches;
		if ( strlen( $first ) !== 2 || strlen( $third ) !== 2 ) return;

		$shortYear = substr( (string) $year, -2 );
		if ( $third === $shortYear )
		{
			// Prefer MM-DD-YY for ambiguous concert dates.
			[ $month, $day ] = $first > 12 ? [ $second, $first ] : [ $first, $second ];
		}
		else if ( $first === $shortYear )
		{
			[ $month, $day ] = [ $second, $third ];
		}
		else return;

		// An invalid concert date must also clear any earlier year-first guess.
		$date = checkdate( $month, $day, $year )
			? DateTime::createFromFormat( '!m-d-Y', $month . '-' . $day . '-' . $year )
			: null;
		$this->set( 'date', $date ?: null );
	}

	private function parseYear(): void
	{
		// Remove any version so regex works better (remove unneeded digits)
		$releaseNameCleaned = $this->cleanup( $this->get('release'), 'version' );

		// Match year
		preg_match_all( self::REGEX_YEAR, $releaseNameCleaned, $matches );

		if ( !empty( $matches[1] ) )
		{
			// If we have any matches, take the last possible value (normally the real year).
			// Release name could have more than one 4 digit number that matches the regex.
			// The first number would belong to the title.
			// Sanitize year if it's not only numeric ("199X"/"200X")
			$year = end( $matches[1] );
			$year = is_numeric( $year ) ? (int) $year : $this->sanitize( $year );
			$this->set( 'year', $year );
		}
		// No Matches? Get year from parsed Date instead.
		else if ( !empty( $this->get( 'date' ) ) )
		{
			$this->set( 'year', (int) $this->get( 'date' )->format( 'Y' ) );
		}
	}

	private function parseDevice(): void
	{
		if ( $this->isType( 'bookware' ) ) return;

		$device = $this->parseAttribute( self::DEVICE, 'device' );
		if ( empty( $device ) ) return;

		// Only one device allowed, get last parsed occurence, may be the right one
		$device = is_array( $device ) ? $device[ count( $device ) - 1 ] : $device;
		$this->set( 'device', $device );
	}

	private function parseFlags(): void
	{
		$flags = $this->parseAttribute( self::FLAGS, 'flags' );
		if ( empty( $flags ) ) return;

		$this->set( 'flags', (array) $flags );
	}

	private function parseGroup(): void
	{
		preg_match( self::REGEX_GROUP, $this->get( 'release' ), $matches );
		$group = $matches[1] ?? null;
		$this->set( 'group', self::isValidGroup( $group ) ? $group : 'NOGRP' );
	}

	public function hasValidGroup(): bool
	{
		return self::isValidGroup( $this->get( 'group' ) );
	}

	// Validate the entire group name without parsing a release.
	public static function isValidGroup( ?string $group ): bool
	{
		if ( $group === null || $group === '' || $group === 'NOGRP' ) return false;
		if ( ctype_alnum( $group ) ) return true;
		if ( str_contains( $group, '(' ) ) return in_array( strtolower( $group ), self::GROUPS_WITH_PARENTHESES, true );
		if ( preg_match( '/^[._]|[._]$/', $group ) || !preg_match( '/[a-z0-9]/i', $group ) ) return false;

		// Allow one non-empty bracket pair, as in [NoFS] or PiRaTeS[TGx].
		if ( !preg_match( '/^[\w.]*(?:\[[\w.]+\][\w.]*)?\z/', $group ) ) return false;

		// Long suffixes with many parts often contain the title or release metadata.
		return strlen( $group ) < 20 || preg_match_all( '/[^._]+/', $group ) <= 4;
	}

	private function getBookwareVersionPattern(): string
	{
		static $pattern;
		return $pattern ??= str_replace( '%monthname%', implode( '|', self::MONTHS ), self::REGEX_VERSION_BOOKWARE );
	}

	// Version (software, games, etc.).
	private function parseVersion(): void
	{
		if ( $this->isType( 'bookware' ) )
		{
			preg_match( '/[._-]' . $this->getBookwareVersionPattern() . '[._-]/ix', $this->get( 'release' ), $matches );
		}
		else if ( !$this->isType( 'ebook' ) && !$this->isType( 'abook' ) && !$this->isType( 'music' ) )
		{
			// Cleanup release name for better matching
			$releaseNameCleaned = $this->cleanup( $this->get('release'), [ 'flags', 'device' ] );
			$regexPattern = '/[._-]' . self::REGEX_VERSION . '[._-]/ix';
			preg_match( $regexPattern, $releaseNameCleaned, $matches );
		}
		if ( empty( $matches ) ) return;

		$version = trim( $matches[1], '.' );
		// Remove win from version for some app cases
		if ( str_contains( strtolower( $version ), 'win' ) )
			$version = trim( str_replace( 'win', '', strtolower( $version ) ), '.' );

		$this->set( 'version', $version );
	}

	private static function getBookwareProviderPattern(): string
	{
		static $pattern;
		return $pattern ??= '/^(?:' . implode( '|', self::BOOKWARE ) . ')[._-]/ix';
	}

	private function parseSource(): void
	{
		if ( $this->isType( 'bookware' ) )
		{
			if ( !preg_match( self::getBookwareProviderPattern(), $this->get( 'release' ), $matches ) ) return;

			$source = rtrim( $matches[0], '._-' );
			if ( $source === strtoupper( $source ) )
				$source = ucwords( strtolower( $source ), '._-' );
		}
		else
		{
			$source = $this->parseAttribute( self::SOURCE, 'source' );
		}

		if ( !empty( $source ) ) $this->set( 'source', $source );
	}

	// format/encoding.
	private function parseFormat(): void
	{
		if ( $this->isType( 'bookware' ) ) return;

		$this->set( 'format', $this->parseAttribute( self::FORMAT, 'format' ) );
	}

	private function parseResolution(): void
	{
		if (
			$this->isType( 'bookware' ) ||
			$this->isType( 'ebook' ) ||
			$this->isType( 'abook' )
		) return;

		$this->set( 'resolution', $this->parseAttribute( self::RESOLUTION, 'resolution' ) );
	}

	private function parseAudio(): void
	{
		if (
			$this->isType( 'bookware' ) ||
			$this->isType( 'ebook' )
		) return;

		$audio = $this->parseAttribute( self::AUDIO );
		if ( !empty( $audio ) ) $this->set( 'audio', $audio );
	}

	// A numeric track title such as 3-2-1 can mimic an audio channel layout.
	private function cleanupMusicAudio(): void
	{
		$audio = $this->get( 'audio' );
		if (
			is_string( $audio ) &&
			preg_match( '/-\d+-(\d)-(\d)-/', $this->get( 'release' ), $channels ) &&
			$audio === $channels[1] . '.' . $channels[2]
		)
		{
			$this->set( 'audio', null );
		}
	}

	private function parseOs(): void
	{
		if ( $this->isType( 'bookware' ) ) return;

		$os = $this->parseAttribute( self::OS );
		// Phone names in desktop utilities often describe the supported device.
		if ( is_array( $os ) && !$this->isPdaGroup() )
		{
			$desktop = array_values( array_diff( $os, self::OS_MOBILE ) );
			if ( $desktop ) $os = count( $desktop ) === 1 ? $desktop[0] : $desktop;
		}
		if ( !empty( $os ) ) $this->set( 'os', $os );
	}

	private function parseSeason(): void
	{
		if (
			$this->isType( 'bookware' ) ||
			$this->isType( 'ebook' )
		) return;

		preg_match( self::REGEX_SEASON, $this->get('release'), $matches );
		if ( empty( $matches ) ) return;

		// key 1 = 1st pattern, key 2 = 2nd pattern
		$season = !empty( $matches[1] ) ? $matches[1] : null;
		$season = empty( $season ) && !empty( $matches[2] ) ? $matches[2] : $season;
		if ( !isset( $season ) ) return;

		$this->set( 'season', (int) $season );

		// We need to exclude some nokia devices, would be falsely parsed as season (S40 or S60)
		if (
			( $season == '40' || $season == '60' ) &&
			(
				$this->get( 'os' ) === 'Symbian' ||
				preg_match( '/[._-]N(7650|66\d0|36\d0)[._-]/ix', $this->get('release') )
			)
		)
		{
			$this->set( 'season', null );
		}
	}

	private function parseEpisode(): void
	{
		// We need to exclude some nokia devices, would be falsely parsed as episode (beginning with N)
		if (
			$this->get( 'os' ) === 'Symbian' ||
			$this->get( 'device' ) === 'Playstation' ||
			preg_match( '/[._-]N(7650|66\d0|36\d0)[._-]/ix', $this->get('release') ) ||
			$this->hasAttribute( [ 'Extended', 'Special Edition' ], 'flags' ) ||
			$this->isType( 'bookware' )
		) return;

		$regexPattern = self::REGEX_EPISODE;
		if (
			(
				$this->isType( 'ebook' ) ||
				$this->isType( 'abook' ) ||
				$this->isType( 'music' )
			) &&
			// Series-Name.S01E01.Episode.Title... = wrongfulyl parsed as music release
			!$this->has('season')
		)
		{
			$regexPattern = self::REGEX_EPISODE_OTHER;
		}

		preg_match( '/[._-]' . $regexPattern . '[._-]/ix', $this->get('release'), $matches );

		if ( !empty( $matches ) )
		{
			// key 1 = 1st pattern, key 2 = 2nd pattern
			// 0 can be a valid value
			$episode = isset( $matches[1] ) && $matches[1] != '' ? $matches[1] : null;
			$episode = !isset( $episode ) && isset( $matches[2] ) && $matches[2] != '' ? $matches[2] : $episode;

			if ( !isset( $episode ) ) return;

			// Sanitize episode if it's not only numeric (eg. more then one episode found "1 - 2")
			if ( is_numeric( $episode ) && $episode !== '0' )
			{
				$episode = (int) $episode;
			}
			else
			{
				$episode = $this->sanitize( str_replace( [ '_', '.', 'a', 'A', '-e', '-E' ], '-', $episode ) );
			}
			$this->set( 'episode', $episode );
		}
		else
		{
			preg_match( '/[._-]' . self::REGEX_DISC . '[._-]/ix', $this->get('release'), $matches );
			if ( empty( $matches ) ) return;
			$this->set( 'disc', (int) $matches[1] );
		}
	}

	/**
	 * Extract the country code from the end of a TV title.
	 */
	private function parseCountry(): void
	{
		if ( strtolower( $this->get( 'type' ) ) !== 'tv' ) return;

		$titleWords = explode( ' ', $this->get( 'title' ) );
		$lastElement = array_key_last( $titleWords );
		$countries = '/^(US|UK|NZ|AU|CA|BE)$/ix';
		$invalidWordsBefore = '/^(the|of|with|and|between|to)$/ix';

		if ( $lastElement === 0 ) return;

		if (
			preg_match( $countries, $titleWords[ $lastElement ] ) &&
			!preg_match( $invalidWordsBefore, $titleWords[ $lastElement - 1 ] )
		)
		{
			$this->set( 'country', $titleWords[ $lastElement ] );
			unset( $titleWords[ $lastElement ] );
			$this->set( 'title', join( ' ', $titleWords ) );
		}
	}

	private function matchesSportsPattern(): bool
	{
		static $sportsPattern;
		$sportsPattern ??= '/^(?:' . implode( '|', self::SPORTS ) . ')[._]/ix';
		return (bool) preg_match( $sportsPattern, $this->get( 'release' ) );
	}

	public function isType( string $type = '' ): bool
	{
		if ( $this->get( 'release' ) === null ) return false;

		if ( $type === 'sports' )
			return $this->matchesSportsPattern() && !$this->hasAttribute( 'Docu', 'flags' );
		else if ( $type === 'bookware' )
		{
			if ( $this->hasAttribute( 'Tutorial', 'flags' ) )
				return true;

			if ( preg_match( '/[._(-]bookware[._)-]/ix', $this->get('release') ) )
				return true;

			return (bool) preg_match( self::getBookwareProviderPattern(), $this->get( 'release' ) );
		}
		else if ( $type === 'music' )
		{
			// A hyphenated movie title can look like an artist and track before .YEAR.metadata-GROUP.
			if (
				preg_match( '/^[\w()]+-+[\w().]+-+[\w()-]+$/ix', $this->get('release') ) &&
				!preg_match( '/\.' . self::REGEX_YEAR_SIMPLE . '\.[^-]+-\w+$/i', $this->get('release') )
			)
				return true;

			if ( preg_match( '/^VA-/ix', $this->get('release') ) )
				return true;

			return false;
		}
		else if ( $type === 'ebook' )
		{
			if ( preg_match( '/[._-](ebook(.\d+)?|comics?)-\w+$/ix', $this->get('release') ) )
				return true;

			return false;
		}
		else if ( $type === 'abook' )
		{
			if ( preg_match( '/[._(-]A(?:UDiO?)?BOOKS?\d*[._)-]/ix', $this->get('release') ) )
				return true;

			return false;
		}
		return false;
	}

	private function isPdaGroup(): bool
	{
		return str_ends_with( strtoupper( $this->get( 'group' ) ), 'PDA' );
	}

	private function isMobile(): bool
	{
		if ( $this->has( 'device' ) )
			return ( self::SECTION_DEVICES[ $this->get( 'device' ) ] ?? '' ) === 'APPS-MOBiLE';

		$format = $this->get( 'format' );
		if ( $format === 'Java Platform, Micro Edition' ) return true;
		if ( $format === 'Java' && $this->isPdaGroup() ) return true;

		return $this->hasAttribute( self::OS_MOBILE, 'os' ) &&
			!$this->hasAttribute( self::FORMATS_VIDEO, 'format' ) &&
			( !$this->has( 'resolution' ) || $this->has( 'version' ) );
	}

	private function parseType( string $section ): void
	{
		// PPC also denotes PowerPC or a video encoded for playback on a Pocket PC.
		if (
			$this->get( 'device' ) === 'Pocket PC' &&
			(
				( !$this->isPdaGroup() && array_diff( (array) $this->get( 'os' ), self::OS_MOBILE ) ) ||
				$this->hasAttribute( [ 'DVDRip', 'BDRip', 'DVB', 'HDTV' ], 'source' ) ||
				$this->has( 'resolution' ) ||
				$this->hasAttribute( self::FORMATS_VIDEO, 'format' )
			)
		) $this->set( 'device', null );

		// Trainer can be part of an episode title or an artist's name.
		if (
			$this->hasAttribute( 'TRAiNER', 'flags' ) &&
			(
				$this->hasAttribute( self::FORMATS_VIDEO, 'format' ) ||
				$this->hasAttribute( [ 'DVDR', 'Bluray' ], 'format' ) ||
				// Require an explicit season marker here, since 4x4 also occurs in game names.
				( $this->has( 'episode' ) && preg_match( self::REGEX_SEASON, $this->get( 'release' ), $matches ) && !empty( $matches[1] ) ) ||
				$this->hasAttribute( self::FORMATS_MUSIC, 'format' ) ||
				( $this->has( 'year' ) && $this->has( 'source' ) && !$this->has( 'device' ) && $this->isType( 'music' ) )
			)
		) $this->removeFlag( 'TRAiNER' );

		$type = $this->guessTypeByParsedAttributes();
		// Screen sizes can resemble episodes, and PDA app names can contain video tags like HDR.
		if (
			( in_array( $type, [ '', 'App', 'Game', 'TV' ], true ) || ( $type === 'Movie' && $this->isPdaGroup() ) ) &&
			$this->isMobile()
		)
		{
			$type = 'App';
			$this->set( 'season', null );
			$this->set( 'episode', null );
		}

		// 2nd: no type found? guess by section
		$type = empty( $type ) ? $this->guessTypeBySection( $section ) : $type;
		// 3rd: set parsed type or default to Movie
		$type = empty( $type ) ? 'Movie' : $type;

		$this->set( 'type', $type );
	}

	/**
	 * Return an empty string if the parsed attributes do not identify a release type.
	 */
	private function guessTypeByParsedAttributes(): string
	{
		if ( stripos( $this->get( 'group' ), 'anime' ) !== false ) return 'Anime';

		$type = '';

		// Bookware
		if ( $this->isType( 'bookware' ) )
		{
			$type = $this->isType( 'ebook' ) ? 'eBook' : 'Bookware';
		}
		// Sports events
		else if ( $this->isType( 'sports' ) )
		{
			$type = 'Sports';
			$release = $this->get( 'release' );
			$match = stripos( $release, '.vs.' ) !== false;

			// NSW is also a team abbreviation in rugby broadcasts.
			if ( $match && $this->get( 'device' ) === 'Nintendo Switch' && $this->hasAttribute( self::FORMATS_VIDEO, 'format' ) )
				$this->set( 'device', null );

			if (
				!empty( $this->get( 'device' ) ) ||
				$this->hasAttribute( self::FLAGS_GAMES, 'flags' ) ||
				$this->hasAttribute( self::SOURCES_GAMES, 'source' ) ||
				in_array( $this->get( 'group' ), self::GROUPS_GAMES ) ||
				in_array( $this->get( 'group' ), self::GROUPS_APPS )
			)
			{
				$type = 'Game';
			}
			else
			{
				// Round and club names can otherwise truncate the match title.
				if ( stripos( $release, '.Final.' ) !== false ) $this->removeFlag( 'Final' );
				if ( $match && stripos( $release, '.St.' ) !== false ) $this->removeFlag( 'Subbed' );
				if ( $match && stripos( $release, '.HC.' ) !== false ) $this->removeFlag( 'Hardcoded Subtitles' );
				if ( stripos( $release, '.VR.vs.' ) !== false ) $this->removeFlag( 'VR' );
			}
		}
		// Font related flags
		else if ( $this->hasAttribute( [ 'FONT', 'FONTSET' ], 'flags' ) )
		{
			$type = 'Font';
		}
		// Abook related flags
		else if ( $this->isType( 'abook' ) ||
			( $this->get( 'source' ) === 'Tape' && stripos( $this->get( 'group' ), 'audiobook' ) !== false ) )
		{
			$type = 'ABook';
		}
		// Music related sources
		else if (
			$this->isType( 'music' ) ||
			$this->hasAttribute( self::SOURCES_MUSIC, 'source' ) ||
			$this->hasAttribute( self::FLAGS_MUSIC, 'flags' )
		)
		{
			// XXX can be the album title before the release year.
			if (
				$this->hasAttribute( 'XXX', 'flags' ) &&
				$this->has( 'year' ) &&
				!$this->hasAttribute( self::FORMATS_VIDEO, 'format' ) &&
				preg_match( '/-XXX-.*' . self::REGEX_YEAR_SIMPLE . '[._)-]/i', $this->get( 'release' ) )
			) $this->removeFlag( 'XXX' );

			if ( $this->hasAttribute( [ 'XXX', 'Imageset' ], 'flags' ) ) return 'XXX';

			$type = 'Music';

			if (
				!empty( $this->get( 'device' ) ) ||
				$this->hasAttribute( self::FLAGS_GAMES, 'flags' ) ||
				$this->hasAttribute( self::SOURCES_GAMES, 'source' ) ||
				in_array( $this->get( 'group' ), self::GROUPS_GAMES )
			)
			{
				$type = 'Game';
			}
			else if ( in_array( $this->get( 'group' ), self::GROUPS_APPS ) )
			{
				$type = 'App';
			}
			else if ( $this->has( 'episode' ) && $this->has( 'season' ) )
			{
				// The NxN season pattern also matches pressing sizes such as 2x12.
				$vinyl = $this->hasAttribute( self::SOURCES_VINYL, 'source' ) &&
					!$this->has( 'resolution' ) &&
					( !$this->has( 'format' ) || $this->hasAttribute( self::FORMATS_MUSIC, 'format' ) ) &&
					preg_match( self::REGEX_SEASON, $this->get( 'release' ), $matches ) && isset( $matches[2] );
				$type = $vinyl ? 'Music' : 'TV';
			}
			else if (
				!empty( $this->get( 'resolution') ) ||
				$this->hasAttribute( self::FORMATS_MVID, 'format' ) ||
				$this->hasAttribute( self::FORMATS_VIDEO, 'format' ) ||
				$this->hasAttribute( self::SOURCES_MVID, 'source' )
			)
			{
				$type = 'MusicVideo';
			}
			else if (
				( !empty( $this->get( 'version' ) ) && $this->get( 'source' ) === null ) ||
				!empty( $this->get( 'os' ) ) ||
				$this->hasAttribute( self::FLAGS_APPS, 'flags' )
			)
			{
				$type = 'App';
			}
		}
		// Magazine can be part of a series, game or software title.
		else if ( $this->isType( 'ebook' ) )
		{
			$type = 'eBook';
		}
		// Anime related flags
		else if (
			$this->hasAttribute( self::FLAGS_ANIME, 'flags' ) ||
			$this->hasAttribute( 'RAWRip', 'source' )
		)
		{
			$type = 'Anime';
		}
		// Docu
		/*else if ( $this->hasAttribute( 'Docu', 'flags' ) )
		{
			$type = 'Docu';
		}*/
		// XXX
		else if ( $this->hasAttribute( self::FLAGS_XXX, 'flags' ) )
		{
			$type = 'XXX';
		}
		// MVid formats
		else if (
			$this->hasAttribute( self::FORMATS_MVID, 'format' ) ||
			$this->hasAttribute( self::SOURCES_MVID, 'source' )
		)
		{
			$type = 'MusicVideo';
		}
		// Games = if device was found or game related flags
		else if (
			$this->hasAttribute( self::FLAGS_GAMES, 'flags' ) ||
			$this->hasAttribute( self::SOURCES_GAMES, 'source' ) ||
			in_array( $this->get( 'group' ), self::GROUPS_GAMES )
		)
		{
			$type = 'Game';
		}
		// Games = if device was found or game related flags
		else if (
			!empty( $this->get( 'device' ) )
		)
		{
			$type = 'Game';

			if ( !empty( $this->get( 'os' ) ) )
				$type = 'App';

			// Edge case: PSV in name
			if ( $this->has('date') && $this->get( 'device' ) === 'PSV' )
			{
				$type = 'Sports';
				$this->set( 'device', null );
			}
		}
		// Do We have an episode?
		else if (
			!empty( $this->get( 'episode' ) ) ||
			!empty( $this->get( 'season' ) ) ||
			$this->hasAttribute( self::SOURCES_TV, 'source' ) )
		{
			// Default to TV
			$type = 'TV';

			// Description with date inside brackets is nearly always music or musicvideo
			if ( preg_match( self::REGEX_DATE_MUSIC, $this->get( 'release' ) ) )
			{
				$type = 'MusicVideo';
			}
			// A TV source alone can also indicate a movie.
			else if (
				empty( $this->get( 'episode' ) ) &&
				empty( $this->get( 'season' ) ) &&
				!$this->has( 'date' )
			)
			{
				$type = 'Movie';
			}
		}
		// Description with date inside brackets is nearly always music or musicvideo
		else if ( preg_match( self::REGEX_DATE_MUSIC, $this->get( 'release' ) ) )
		{
			$type = !empty( $this->get( 'resolution' ) ) ? 'MusicVideo' : 'Music';
		}
		// Dated WEB broadcasts can omit the resolution.
		else if (
			$this->has( 'date' ) &&
			(
				$this->has( 'resolution' ) ||
				(
					$this->get( 'source' ) === 'WEB' &&
					$this->hasAttribute( self::FORMATS_VIDEO, 'format' ) &&
					preg_match( '/[._(-]' . self::REGEX_DATE . '[._)-]/ix', $this->get( 'release' ) )
				)
			)
		)
		{
			$type = 'TV';
		}
		// Not TV, so first check for movie related flags
		else if ( $this->hasAttribute( self::FLAGS_MOVIE, 'flags' ) )
		{
			$type = 'Movie';
		}
		// Music if music format and no version
		else if ( $this->hasAttribute( self::FORMATS_MUSIC, 'format' ) )
		{
			$type = 'Music';

			if ( !empty( $this->get( 'version' ) ) && $this->get( 'source' ) === null )
				$type = 'App';
		}
		// App = if os is set or software (also game) related flags
		else if (
			(
				(
					!empty( $this->get( 'os' ) ) ||
					!empty( $this->get( 'version' ) ) ||
					$this->hasAttribute( self::FLAGS_APPS, 'flags' )
				) &&
				!$this->hasAttribute( self::FORMATS_VIDEO, 'format' )
			) ||
			in_array( $this->get( 'group' ), self::GROUPS_APPS )
		)
		{
			$type = 'App';
		}
		// Last time to check for some movie stuff
		else if (
			$this->hasAttribute( self::SOURCES_MOVIES, 'source' ) ||
			$this->hasAttribute( self::FORMATS_VIDEO, 'format' ) ||
			( $this->get( 'resolution' ) &&
				(
					$this->get( 'year' ) ||
					$this->get( 'format' ) ||
					$this->get( 'source' ) === 'Bluray' ||
					$this->get( 'source' ) === 'DVD'
				)
			)
		)
		{
			$type = 'Movie';
		}

		return $type;
	}

	/**
	 * Return the first type matching the section, or an empty string if none match.
	 */
	private function guessTypeBySection( string $section ): string
	{
		if ( empty( $section ) ) return '';

		// Loop all types
		foreach ( self::TYPE as $typeParentKey => $typeValue )
		{
			// A SPORTS hint must not override a documentary tag.
			if ( $typeParentKey === 'Sports' && $this->hasAttribute( 'Docu', 'flags' ) ) continue;

			foreach ( (array) $typeValue as $value )
			{
				preg_match( '/' . $value . '/ix', $section, $matches );
				if ( !empty( $matches ) ) return $typeParentKey;
			}
		}

		return '';
	}

	/**
	 * Derive the PreDB section from the final attributes and the original section hint.
	 */
	private function parseSection( string $section ): string
	{
		$type = $this->get( 'type' );
		$group = $this->get( 'group' );
		$format = self::SECTION_FORMATS[ $this->get( 'format' ) ?? '' ] ?? '';
		$device = self::SECTION_DEVICES[ $this->get( 'device' ) ?? '' ] ?? '';
		$hd = in_array( $this->get( 'resolution' ), self::SECTION_HD, true ) ? '-HD' : '';
		$zeroDay = stripos( $section, '0day' ) !== false;
		$source = $this->get( 'source' );
		$source = match ( true ) {
			in_array( $source, self::SOURCES_WEB, true ) => 'WEB',
			in_array( $source, self::SOURCES_VINYL, true ) => 'ViNYL',
			in_array( $source, [ 'MDVDR', 'Bluray', 'MBluray' ], true ) => strtoupper( $source ),
			default => '',
		};

		// These flags take precedence over the release type.
		if ( !$hd && !$format && $this->hasAttribute( 'Subpack', 'flags' ) ) return 'SUBPACK';
		if ( $this->hasAttribute( 'Cover', 'flags' ) ) return 'COVERS';
		if ( $this->hasAttribute( 'Trailer', 'flags' ) ) return 'TRAiLER';
		if ( $this->hasAttribute( 'Ringtone', 'flags' ) ) return 'RiNGTONES';

		if ( $type === 'ABook' || stripos( $section, 'audiobook' ) !== false || stripos( $group, 'audiobook' ) !== false )
			return 'ABOOK';
		if ( $type === 'eBook' ) return $this->hasAttribute( 'XXX', 'flags' ) ? 'XXX' : 'EBOOK';
		if ( $type === 'Bookware' ) return $zeroDay ? 'BOOKWARE-0DAY' : 'BOOKWARE';
		if ( $type === 'Font' ) return 'FONT';
		if ( $type === 'Anime' ) return 'ANiME';
		if ( $type === 'Sports' ) return 'SPORTS';

		$complete = $this->hasAttribute( 'Complete', 'flags' );
		$protected = $section === 'ANiME' || $section === 'DOCU';
		$docu = $this->hasAttribute( 'Docu', 'flags' ) || stripos( $group, 'doku' ) !== false;
		if ( $type === 'TV' && !$protected )
		{
			if ( $docu ) return 'DOCU';
			if ( $format === 'DVDR' || ( $complete && $format === 'BLURAY' ) ) return 'TV-' . $format;
			if ( $format === 'XViD' ) return 'TV-XViD';

			$section = 'TV';
			if ( $source === 'WEB' ) $section .= '-WEB';
			$section .= $hd;
			if ( $format && !in_array( $format, [ 'VCD', 'SVCD', 'AVC', 'MP3', 'FLAC' ], true ) )
				$section .= '-' . $format;

			return match ( $section ) {
				'TV-WEB', 'TV-X265' => 'TV',
				'TV-WEB-HD' => 'TV-HD',
				default => $section,
			};
		}

		if ( $type === 'Music' )
		{
			$format = $format ?: 'MP3';
			if ( $source && ( $format === 'MP3' || $format === 'FLAC' ) ) return $format . '-' . $source;
			return $format;
		}

		$musicDisc = [ 'MBLURAY', 'MDVDR' ];
		if ( $type === 'MusicVideo' || in_array( $format, $musicDisc, true ) || in_array( $source, $musicDisc, true ) )
		{
			if ( in_array( $format, $musicDisc, true ) ) return $format;
			if ( $format === 'BLURAY' || $format === 'DVDR' ) return 'M' . $format;
			return in_array( $source, $musicDisc, true ) ? $source : 'MViD';
		}

		if ( $type === 'XXX' )
		{
			if ( $zeroDay ) return 'XXX-0DAY';
			if ( $this->hasAttribute( 'Imageset', 'flags' ) ) return 'XXX-iMAGESET';
			if ( ( $complete && $format ) || $format === 'BLURAY' || $format === 'DVDR' ) return 'XXX-COMPLETE';
			return 'XXX' . $hd;
		}

		if ( $type === 'Game' || $type === 'App' )
		{
			if ( $device ) return $device;
			if ( $section === 'APPS-MOBiLE' || $this->isMobile() ) return 'APPS-MOBiLE';
			if ( $type === 'Game' )
			{
				if ( $zeroDay ) return 'GAMES-0DAY';
				if ( $this->hasAttribute( [ 'TRAiNER', 'DOX', 'Update' ], 'flags' ) ) return 'GAMES-DOX';
				if ( $section && stripos( $this->get( 'release' ), $section ) === false && !empty( $this->get( 'version' ) ) )
					return 'GAMES-DOX';
				return 'GAMES';
			}

			if (
				$section === 'GAMES-DOX' &&
				$this->hasAttribute( 'KEYGEN', 'flags' ) &&
				in_array( $group, self::GROUPS_APPS, true )
			) return 'APPS';
			if ( !$zeroDay && str_contains( $section, 'GAMES' ) ) return $section;
			return $zeroDay ? 'APPS-0DAY' : 'APPS';
		}

		if ( $type === 'Movie' && !$protected )
		{
			if ( $docu ) return 'DOCU';
			if ( $format === 'BLURAY' ) return $hd ? ( $section ?: 'PRE' ) : 'BLURAY';
			if ( in_array( $format, [ 'DVDR', 'VCD', 'SVCD', 'XViD' ], true ) )
				return $section === 'VCD' ? 'VCD' : $format;
			if ( $device ) return $device;
			if ( $format === 'AVC' ) return 'BLURAY-AVC';
			if ( ( $complete || !$format ) && $source === 'BLURAY' && !$hd ) return 'BLURAY';
			if ( $format && $format !== 'MP3' && $format !== 'FLAC' ) return $format . $hd;
			if ( $source || $format ) return 'MOViES' . $hd;
		}

		return $section ?: 'PRE';
	}

	private function parseEpisodeTitle( string $release, string $type ): string
	{
		$attributes = $type === 'anime'
			? [ 'flags', 'format', 'language', 'resolution', 'source', 'year' ]
			: [ 'audio', 'flags', 'format', 'language', 'resolution', 'source' ];

		$release = $this->cleanup( $release, $attributes );
		preg_match( self::REGEX_TITLE_TV_EPISODE, $release, $matches );

		$title = $matches[1] ?? '';
		return $type !== 'anime' && $title === '.' ? '' : $title;
	}

	private function parseTitle(): void
	{
		$type = strtolower( $this->get( 'type' ) );
		$releaseNameCleaned = str_replace( ',', '', $this->get('release') );

		// Sports documentaries can put the film title after the competition year.
		if ( $type === 'movie' && $this->hasAttribute( 'Docu', 'flags' ) && $this->matchesSportsPattern() )
			$type = 'sports';

		// Main title vars
		$title = $titleExtra = null;

		// We only break if we have some results.
		// If the case doenst't deliver results, it runs till default
		// which is the last escape and should deliver something.
		switch ( $type )
		{
			// Music artist + release title (album/single/track name, etc.)
			case 'music':
			case 'abook':
			case 'musicvideo':

				// Setup regex pattern
				$regexPattern = self::REGEX_TITLE_MUSIC;
				$regexUsed = 'REGEX_TITLE_MUSIC';

				if ( $type === 'abook' )
				{
					$regexPattern = self::REGEX_TITLE_ABOOK;
					$regexUsed = 'REGEX_TITLE_ABOOK';
				}
				else if ( $type === 'musicvideo' )
				{
					$regexPattern = self::REGEX_TITLE_MVID;
					$regexUsed = 'REGEX_TITLE_MVID';
				}

				// Search and replace pattern in regex pattern for better matching
				$regexPattern = $this->cleanupPattern( $this->get('release'), $regexPattern, [ 'audio', 'flags', 'format', 'group', 'language', 'source' ] );

				// Dates inside brackets with other words are also part of the title.
				if ( !preg_match( self::REGEX_DATE_MUSIC, $releaseNameCleaned ) )
				{
					if ( $type === 'music' )
						$releaseNameCleaned = $this->cleanup( $releaseNameCleaned, 'date' );

					$regexPattern = $this->cleanupPattern( $this->get('release'), $regexPattern, [ 'regex_date', 'regex_date_monthname', 'year' ] );
				}

				// Match title
				preg_match( $regexPattern, $releaseNameCleaned, $matches );

				if ( !empty( $matches ) )
				{
					// Full match
					$title = $matches[1];

					if ( $type === 'music' )
					{
						$title = rtrim( $title, '-' );
						if ( preg_match( self::REGEX_MUSIC_ARTIST, $title, $parts ) )
						{
							$title = $parts[1];
							$titleExtra = preg_replace( self::REGEX_MUSIC_CATALOGUE, '', $parts[2] );
						}
						break;
					}

					if ( $type === 'abook' && !empty( $matches[2] ) )
					{
						$titleExtra = $matches[3] ?? null;
						break;
					}

					// Split the title in the respective parts
					$titleSplitted = explode( '-', $title );

					if ( !empty( $titleSplitted ) )
					{
						// First value is the artist = title
						// We need the . for proper matching cleanup episode.
						$title = $this->cleanup( '.' . $titleSplitted[0], 'episode' );

						// Unset this before the loop
						unset( $titleSplitted[0] );

						// Separator
						$separator = $type === 'abook' ? ' - ' : '-';

						// Loop remaining parts and set title extra
						$i = 0;
						foreach( $titleSplitted as $titlePart )
						{
							// We need the . for proper matching cleanup episode.
							$titlePart = $this->cleanup( '.' . $titlePart . '.', 'episode' );
							$titlePart = trim( $titlePart, '.' );

							if ( !empty( $titlePart ) )
							{
								// First index is ok
								if (
									$i === 0 ||
									(
										// Other indexes ...
										$i > 0 &&
										(
											// ...only with certain chars
											str_contains( $titlePart, '_' ) ||
											str_contains( $titlePart, ')' ) ||
											is_numeric( $titlePart )
										)
									)
								)
								{
									$titleExtra = !empty( $titleExtra ) ? $titleExtra . $separator . $titlePart : $titlePart;
								}
							}

							$i++;
						}
					}
					break;
				}

				// Jump to default if no title found
				if ( empty( $title ) ) goto standard;

			case 'game':
			case 'app':
				// Setup regex pattern
				$regexPattern = self::REGEX_TITLE_APP;
				$regexUsed = 'REGEX_TITLE_APP';

				// Search and replace pattern release name
				//$releaseNameCleaned = $this->cleanup( $releaseNameCleaned, 'disc' );

				// Search and replace pattern in regex pattern for better matching
				$regexPattern = $this->cleanupPattern( $releaseNameCleaned, $regexPattern, [ 'device', 'os', 'resolution' ] );

				if ( $type === 'game' )
				{
					$regexPattern = $this->cleanupPattern( $releaseNameCleaned, $regexPattern, [ 'disc', 'flags', 'language', 'source' ] );
				}

				// Match title
				preg_match( $regexPattern, $releaseNameCleaned, $matches );

				if ( !empty( $matches ) )
				{
					$title = $matches[1];
					break;
				}

				// Jump to default if no title found
				if ( empty( $title ) ) goto standard;

			case 'tv':
			case 'sports':
			case 'docu':

				// Setup regex pattern
				$regexPattern = self::REGEX_TITLE_TV;
				$regexUsed = 'REGEX_TITLE_TV';

				// Remove groups like T0nK4 before cleanup replaces the group separator.
				$episodeTitle = $releaseNameCleaned;
				if ( $type === 'sports' && $this->get( 'group' ) !== 'NOGRP' )
					$episodeTitle = preg_replace( self::REGEX_GROUP, '', $episodeTitle );
				$release_name_no_year = $this->cleanup( $episodeTitle, [ 'disc', 'format', 'year' ] );
				preg_match( $regexPattern, $release_name_no_year, $matches );

				// Check for matches with regex title tv
				if ( !empty( $matches ) )
				{
					$title = $matches[1];

					$regexPattern = self::REGEX_TITLE_TV_EPISODE;
					$regexUsed .= ' + REGEX_TITLE_TV_EPISODE';
					$titleExtra = $this->parseEpisodeTitle( $releaseNameCleaned, $type );

					// If multiple episodes (1-2) episodes get wrongfully parse as title, so remove it
					// The regex is 'too' ungreedy.
					// Title extra would only be the second episode number
					// and it isn't always numeric: 8 / e8 / e08
					if ( is_numeric( preg_replace( '/[a-zA-Z]+/', '', $titleExtra ) ) )
					{
						if (
							strlen( $titleExtra ) <= 3 &&
							$this->has( 'episode' ) &&
							str_contains( $this->get( 'episode' ), (int) $titleExtra )
						)
						{
							$titleExtra = '';
						}
					}

					break;
				}
				// Try to match Sports match
				else
				{
					// Setup regex pattern
					$regexPattern = self::REGEX_TITLE_TV_DATE;
					$regexUsed = 'REGEX_TITLE_TV_DATE';

					// Split at the whole competition season, including the second year.
					if ( $type === 'sports' && $this->has( 'year' ) && !$this->has( 'date' ) )
						$regexPattern = str_replace( '%year%', self::REGEX_SPORTS_SEASON, $regexPattern );

					// Search and replace pattern in regex pattern for better matching
					$regexPattern = $this->cleanupPattern( $this->get('release'), $regexPattern, [ 'flags', 'format', 'language', 'resolution', 'source', 'regex_date', 'year' ] );

					// Match Dated/Sports match title
					preg_match( $regexPattern, $releaseNameCleaned, $matches );

					if ( !empty( $matches ) )
					{
						// 1st match = event (nfl, mlb, etc.)
						$title = $matches[1];
						// 2nd match = specific event name (eg. team1 vs team2)
						$titleExtra = !empty( $matches[2] ) && $matches[2] !== '.' ? $matches[2] : '';

						break;
					}
				}

				// Jump to default if no title found
				if ( empty( $title ) ) goto standard;

			case 'anime':

				// Setup regex pattern
				$regexPattern = self::REGEX_TITLE_TV;
				$regexUsed = 'REGEX_TITLE_TV';

				// Match title
				preg_match( $regexPattern, $releaseNameCleaned, $matches );

				// Check for matches with regex title tv
				if ( !empty( $matches ) )
				{
					$title = $matches[1];

					$regexPattern = self::REGEX_TITLE_TV_EPISODE;
					$regexUsed .= ' + REGEX_TITLE_TV_EPISODE';
					$titleExtra = $this->parseEpisodeTitle( $releaseNameCleaned, $type );

					break;
				}

				// Jump to default if no title found
				if ( empty( $title ) ) goto standard;

			case 'xxx':
				$matches = [];

				// Some XXX releases with episode
				if ( !empty( $this->get( 'episode' ) ) )
				{
					// Check for episode
					$regexPattern = self::REGEX_TITLE_TV;
					$regexUsed = 'REGEX_TITLE_TV';

					// Match title
					preg_match( $regexPattern, $releaseNameCleaned, $matches );

					// Check for matches with regex title tv
					if ( !empty( $matches ) )
					{
						$title = $matches[1];

						$regexPattern = self::REGEX_TITLE_TV_EPISODE;
						$regexUsed .= ' + REGEX_TITLE_TV_EPISODE';
						$titleExtra = $this->parseEpisodeTitle( $releaseNameCleaned, $type );

						break;
					}
				}

				// Default pattern
				if ( empty( $title ) )
				{
					// Setup regex pattern
					$regexPattern = !empty( $this->get( 'date' ) ) ? self::REGEX_TITLE_XXX_DATE : self::REGEX_TITLE_XXX;
					$regexUsed = !empty( $this->get( 'date' ) ) ? 'REGEX_TITLE_XXX_DATE' : 'REGEX_TITLE_XXX';

					// Search and replace pattern in regex pattern for better matching
					$regexPattern = $this->cleanupPattern( $this->get('release'), $regexPattern, [ 'flags', 'year', 'language', 'source', 'regex_date', 'regex_date_monthname' ] );

					// Match title
					preg_match( $regexPattern, $releaseNameCleaned, $matches );

					if ( !empty( $matches ) )
					{
						// 1st Match = Publisher, Website, etc.
						$title = $matches[1];
						// 2nd Match = Specific release name (movie/episode/model name, etc.)
						$titleExtra = !empty( $matches[2] ) ? $matches[2] : '';

						break;
					}
				}

				// Jump to default if no title found
				if ( empty( $title ) ) goto standard;

			case 'ebook':

				// Setup regex pattern
				$regexPattern = self::REGEX_TITLE_EBOOK;
				$regexUsed = 'REGEX_TITLE_EBOOK';

				// Cleanup release name for better matching
				$releaseNameCleaned = $this->cleanup( $releaseNameCleaned, 'episode' );

				// Search and replace pattern in regex pattern for better matching
				$regexPattern = $this->cleanupPattern( $this->get('release'), $regexPattern, [ 'flags', 'format', 'language', 'regex_date', 'regex_date_monthname', 'year' ] );

				// Match title
				preg_match( $regexPattern, $releaseNameCleaned, $matches );

				if ( !empty( $matches ) )
				{
					// Full match
					$title = $matches[1];

					// Split the title in the respective parts
					$titleSplitted = explode( '-', $title );

					if ( !empty( $titleSplitted ) )
					{
						// First value is the artist = title
						$title = $titleSplitted[0];
						// Unset this before the loop
						unset( $titleSplitted[0] );
						// Loop remaining parts and set title extra
						foreach( $titleSplitted as $title_part )
						{
							if ( !empty( $title_part ) )
								$titleExtra = !empty( $titleExtra ) ? $titleExtra . ' - ' . $title_part : $title_part;
						}
					}
					break;
				}

				// Jump to default if no title found
				if ( empty( $title ) ) goto standard;

			case 'font':

				// Setup regex pattern
				$regexPattern = self::REGEX_TITLE_FONT;
				$regexUsed = 'REGEX_TITLE_FONT';

				// Cleanup release name for better matching
				$releaseNameCleaned = $this->cleanup( $releaseNameCleaned, [ 'version', 'os', 'format' ] );

				// Match title
				preg_match( $regexPattern, $releaseNameCleaned, $matches );

				if ( !empty( $matches ) )
				{
					$title = $matches[1];
					break;
				}

				// Jump to default if no title found
				if ( empty( $title ) ) goto standard;

			case 'bookware':
				// Only a known provider allows the group to end a title without a Bookware tag.
				$regexPattern = self::REGEX_TITLE_BOOKWARE;
				if ( preg_match( self::getBookwareProviderPattern(), $this->get( 'release' ) ) )
				{
					$regexPattern = str_replace( '%source%', preg_quote( $this->get( 'source' ), '/' ), $regexPattern );
					$regexPattern = $this->cleanupPattern( $releaseNameCleaned, $regexPattern, [ 'flags', 'group' ] );
				}
				$regexUsed = 'REGEX_TITLE_BOOKWARE';

				// Match only the tag in the suffix, even if the course name contains the same language.
				if ( $this->has( 'language' ) )
				{
					$languages = [];
					$pattern = $this->cleanupPattern( $releaseNameCleaned, self::REGEX_LANGUAGE_BOOKWARE, [ 'flags', 'group' ] );
					foreach ( $this->get( 'language' ) as $code => $name )
					{
						$names = implode( '|', (array) self::LANGUAGES[ $code ] );
						$regex = str_replace( '%language_pattern%', $names, $pattern );
						if ( !preg_match( $regex, $releaseNameCleaned, $match, PREG_OFFSET_CAPTURE ) ) continue;

						// A repeated word with identical casing can be the subject of the course.
						[ $tag, $offset ] = $match[0];
						$words = preg_split( '/[._-]/', substr( $releaseNameCleaned, 0, $offset ) );
						if ( in_array( substr( $tag, 1 ), $words, true ) ) continue;

						$languages[ $code ] = $name;
						// Keep the boundary so the preceding word cannot join the trailing flags.
						$releaseNameCleaned = substr_replace( $releaseNameCleaned, '.', $offset, strlen( $tag ) );
					}
					$this->set( 'language', $languages );
				}
				$releaseNameCleaned = $this->cleanup( $releaseNameCleaned, 'version' );

				preg_match( $regexPattern, $releaseNameCleaned, $matches );

				if ( !empty( $matches ) )
				{
					$title = $matches[1];
					break;
				}

				goto standard;

			// Movie
			default:

				// Jump in here for default matching
				standard:

				// Setup regex pattern
				$regexPattern = self::REGEX_TITLE_TV_DATE;
				$regexUsed = 'REGEX_TITLE_TV_DATE';

				// Search and replace pattern in regex pattern for better matching
				$regexPattern = $this->cleanupPattern( $this->get('release'), $regexPattern, [ 'flags', 'format', 'language', 'resolution', 'source' ] );

				// Cleanup release name for better matching
				if ( $type === 'xxx' )
				{
					$releaseNameCleaned = $this->cleanup( $releaseNameCleaned, [ 'episode', 'monthname', 'daymonth' ] );
				}

				// Try first date format
				// NFL.2021.01.01.Team1.vs.Team2.1080p...
				$regexPattern = str_replace( '%dateformat%', '(?:\d+[._-]){3}', $regexPattern );

				// Match Dated/Sports match title
				preg_match( $regexPattern, $releaseNameCleaned, $matches );

				if ( !empty( $matches ) && !empty( $matches[2] ) )
				{
					// 1st match = event (nfl, mlb, etc.)
					$title = $matches[1];
					// 2nd match = specific event name (eg. team1 vs team2)
					$titleExtra = $matches[2];
				}
				else
				{
					// Setup regex pattern
					$regexPattern = self::REGEX_TITLE_MOVIE;
					$regexUsed = 'REGEX_TITLE_MOVIE';

					// Search and replace pattern in regex pattern for better matching
					$regexPattern = $this->cleanupPattern( $this->get('release'), $regexPattern, [ 'audio', 'disc', 'flags', 'format', 'language', 'resolution', 'source', 'year' ] );

					// Match title
					preg_match( $regexPattern, $releaseNameCleaned, $matches );

					if ( !empty( $matches ) )
					{
						$title = $matches[1];
					}
					// No matches? Try simplest regex pattern.
					else
					{
						// Some very old (or very wrong named) releases dont have a group at the end.
						// But I still wanna match them, so we check for the '-'.
						$regexPattern = self::REGEX_TITLE;
						$regexUsed = 'REGEX_TITLE';

						// This should be default, because we found the '-'.
						if ( str_contains( $releaseNameCleaned, '-' ) )
							$regexPattern .= '-';

						// Match title
						preg_match( '/^' . $regexPattern . '/ix', $releaseNameCleaned, $matches );

						// If nothing matches here, this release must be da real shit!
						$title = !empty( $matches ) ? $matches[1] : '';
					}
				}
		}

		// Only for debugging
		$this->set( 'debug', $regexUsed . ': ' . $regexPattern );

		// Sanitize and set title
		$title = $this->sanitize( $title );
		$title = $title === 'VA' ? 'Various' : $title;
		$this->set( 'title', $title );

		// Sanitize and set title extra
		// Title extra needs to have null as value if empty string.
		$titleExtra = empty( $titleExtra ) ? null : $titleExtra;
		if ( isset( $titleExtra ) )
			$this->set( 'title_extra', $this->sanitize( $titleExtra ) );
	}

	/**
	 * Find matching attribute keys in pattern order.
	 *
	 * @param array<string, string|string[]> $attribute Patterns grouped by attribute key.
	 * @return string|string[]|null A single key, multiple keys, or null if none match.
	 */
	private function parseAttribute( array $attribute, string $type = '' ): string|array|null
	{
		$attributeKeys = [];
		$releaseNameCleaned = $this->get('release');

		// Match sources such as -Promo_VLS-FLAC with the same separator on both sides.
		if ( $type === 'source' )
			$releaseNameCleaned = preg_replace( '/-PROMO[._]/i', '-PROMO-', $releaseNameCleaned );

		// Separate adjacent flags in -OST_Special_Edition- and -Deluxe_Edition_Reissue-.
		if ( $type === 'flags' )
		{
			$edition = '((?:SPECIAL|DELUXE)[._-]EDITION)';
			$releaseNameCleaned = preg_replace( [ '/[._]' . $edition . '-/i', '/-' . $edition . '[._]/i' ], '-$1-', $releaseNameCleaned );
		}

		// The alternatives in the Maxi Single pattern can match either parenthesis.
		$hasParenthesis = str_contains( $releaseNameCleaned, '(' ) || str_contains( $releaseNameCleaned, ')' );
		// Keep iTunes (iT) distinct from Italian (IT).
		$caseSensitive = [ 'PAL', 'OST', 'DAT Tape', 'iT' ];

		foreach ( $attribute as $attrKey => $attrPattern )
		{
			foreach ( (array) $attrPattern as $pattern )
			{
				if ( ctype_alnum( $pattern ) && stripos( $releaseNameCleaned, $pattern ) === false )
					continue;

				$flags = in_array( $attrKey, $caseSensitive, true ) || in_array( $pattern, $caseSensitive, true ) ? 'x' : 'ix';

				// V1 historically leaves its placeholders unresolved.
				if ( $type === 'flags' && $attrKey !== 'V1' && str_contains( $pattern, '%' ) )
				{
					// Only skip patterns known to require the literal flag name.
					if (
						in_array( $attrKey, [ 'Cover', 'Final', 'HR', 'New', 'Promo', 'TRAiNER', 'V2', 'V3', 'Vertical' ], true ) &&
						stripos( $releaseNameCleaned, $attrKey ) === false
					) continue;

					$this->recheckFlags = true;
					$pattern = $this->cleanupPattern( $releaseNameCleaned, $pattern, [ 'flags', 'format', 'source', 'language', 'resolution' ] );
				}

				// Some patterns must appear immediately before the group suffix.
				if ( str_contains( $pattern, '$' ) )
				{
					$pattern = str_replace( '$', '', $pattern );
					$matches = preg_match( '/[._-]' . $pattern . '(?:-[\w.]+){1,2}$/' . $flags, $releaseNameCleaned );
				}
				else
				{
					// Match the same separator on both sides or the group suffix.
					$matches = preg_match( '/([._-])' . $pattern . '(?:\1|(?:-[\w.]+){1,2}$)/' . $flags, $releaseNameCleaned );
					if ( !$matches && $hasParenthesis )
						$matches = preg_match( '/\(' . $pattern . '\)/' . $flags, $releaseNameCleaned );
					if ( !$matches && $type === 'format' )
						$matches = preg_match( '/[._]' . $pattern . '$/' . $flags, $releaseNameCleaned );
				}

				if ( !$matches ) continue;
				if ( $type === 'format' || $type === 'resolution' ) return $attrKey;
				if ( $type === 'source' )
				{
					// Vinyl can occur in an episode title before the actual video source.
					if (
						in_array( $attrKey, self::SOURCES_VINYL, true ) &&
						$this->has( 'season' ) && $this->has( 'episode' ) &&
						$this->hasAttribute( self::FORMATS_VIDEO, 'format' )
					) continue;

					// Stan can be a player's first name. Keep it only if no later source matches.
					if ( $attrKey !== 'Stan' || stripos( $this->get( 'release' ), '.vs.' ) === false || !$this->isType( 'sports' ) )
						return $attrKey;
				}

				$attributeKeys[] = $attrKey;
				break;
			}
		}

		if ( empty( $attributeKeys ) ) return null;
		return count( $attributeKeys ) === 1 ? $attributeKeys[0] : $attributeKeys;
	}

	/**
	 * Check whether any supplied value matches the named attribute, ignoring case.
	 *
	 * @param string|int|string[]|int[] $values A single value or a list of alternatives.
	 */
	public function hasAttribute( mixed $values, string $attributeName ): bool
	{
		$attribute = $this->get( $attributeName );
		if ( $attribute === null || $attribute instanceof DateTime ) return false;

		foreach ( (array) $values as $value )
		{
			foreach( (array) $attribute as $attr_value )
			{
				if ( strtolower( $value ) === strtolower( $attr_value ) )
					return true;
			}
		}

		return false;
	}

	/**
	 * @param array<string, string|string[]> $patterns
	 * @param string|string[] $values Attribute keys to look up.
	 * @return array<int, string|string[]> Matching patterns in the requested order.
	 */
	private function getAttributePatterns( array $patterns, string|array $values ): array
	{
		$attributes = [];
		foreach ( (array) $values as $value )
		{
			// Dynamic bookware sources may have no matching pattern.
			if ( !empty( $patterns[ $value ] ) )
				$attributes[] = $patterns[ $value ];
		}

		return $attributes;
	}

	/**
	 * Remove selected attributes before matching the release name.
	 *
	 * @param string|string[] $informations Attribute names to remove.
	 */
	private function cleanup( string $releaseName, string|array $informations ): string
	{
		// Just return if no information name was passed.
		if ( empty( $informations ) || empty( $releaseName ) ) return $releaseName;

		foreach ( (array) $informations as $information )
		{
			// Get information value
			$informationValue = $this->get( $information );
			// Get date as value if looking for "daymonth" or "month" (ebooks)
			if ( str_contains( $information, 'month' ) || str_contains( $information, 'date' ) )
				$informationValue = $this->get( 'date' );

			if (
				!isset( $informationValue ) ||
				$informationValue === ''
			) continue;

			$attributes = [];

			// Get proper attr value
			switch ( $information )
			{
				case 'audio':
					$attributes = $this->getAttributePatterns( self::AUDIO, $informationValue );
					break;

				case 'date':
					// Preserve the artist separator and turn "-date_venue" into "_-_venue".
					$releaseName = preg_replace_callback( '/[._-]' . self::REGEX_DATE . '[._-]/', static function ( array $match ): string {
						$separator = $match[0][0];
						return $separator === '-' && str_ends_with( $match[0], '_' ) ? '_-_' : $separator;
					}, $releaseName, 1 );
					break;

				case 'daymonth':
					// Clean up day and month number from rls
					$attributes = [
						$informationValue->format( 'd' ) . '(th|rd|nd|st)?',
						$informationValue->format( 'j' ) . '(th|rd|nd|st)?',
						$informationValue->format( 'm' )
					];
					break;

				case 'device':
					$attributes[] = self::DEVICE[ $informationValue ];
					break;

				case 'disc':
					if ( !empty( $this->get( 'disc' ) ) )
						$attributes[] = self::REGEX_DISC;

					break;

				case 'format':
					$attributes = $this->getAttributePatterns( self::FORMAT, $informationValue );
					break;

				case 'episode':
					if ( $this->isType( 'ebook' ) || $this->isType( 'abook' ) )
					{
						$attributes[] = self::REGEX_EPISODE_OTHER;
					}
					else
					{
						$attributes[] = self::REGEX_EPISODE;
					}
					break;

				case 'flags':
					// Flags are always saved as array, so loop them.
					foreach ( $informationValue as $flag )
					{
						// Skip some flags, needed for proper software/game title regex.
						if ( $flag != 'UPDATE' && $flag != '3D' )
							$attributes[] = self::FLAGS[ $flag ];
					}
					break;

				case 'language':
					foreach( $informationValue as $languageCodeKey => $language )
					{
						$attributes[] = self::LANGUAGES[ $languageCodeKey ];
					}
					break;

				case 'monthname':
					// Replace all ( with (?: for non capturing
					$monthname = preg_replace( '/\((?!\?)/ix', '(?:', self::REGEX_DATE_MONTHNAME );
					// Get monthname pattern
					$monthname = str_replace( '%monthname%', self::MONTHS[ $informationValue->format( 'n' ) ], $monthname );
					$attributes[] = $monthname;
					break;

				case 'os':
					$attributes = $this->getAttributePatterns( self::OS, $informationValue );
					break;

				case 'resolution':
					$attributes[] = self::RESOLUTION[ $informationValue ];
					break;

				case 'source':
					$attributes = $this->getAttributePatterns( self::SOURCE, $informationValue );
					break;

				case 'version':
					if ( $this->isType( 'bookware' ) )
					{
						$attributes[] = $this->getBookwareVersionPattern();
					}
					else
					{
						$attributes[] = self::REGEX_VERSION;
					}
					break;

				case 'year':
					$attributes[] = self::REGEX_YEAR_SIMPLE;
					break;

			}

			// Loop attributes if not empty and preg replace to cleanup
			if ( empty( $attributes ) ) continue;

			foreach ( $attributes as $attribute )
			{
				foreach ( (array) $attribute as $value )
				{
					// Exception for OS
					if ( $information === 'os' )
						$value = '(?:for[._-])?' . $value;

					$regexPattern = '/[._(-]' . $value . '[._)-]/ix';

					// Remove $ from specific patterns
					if ( str_contains( $value, '$' ) )
					{
						$value = str_replace( '$', '', $value );
						$regexPattern = '/[._(-]' . $value . '-(?:[\w.-]+){1,2}$/ix';
					}

					// We need to replace all findings with double dots for proper matching later on.
					$releaseName = preg_replace( $regexPattern, '..', $releaseName );

					// Replace format at the end if no group name
					if ( $information === 'format' )
						$releaseName = preg_replace( '/[._]' . $value . '$/ix', '..', $releaseName );
				}
			}
		}

		return $releaseName;
	}

	/**
	 * Replace %attribute% placeholders with patterns for the parsed values.
	 *
	 * @param string[] $informations Attribute names to substitute.
	 */
	private function cleanupPattern( string $releaseName, string $regexPattern, array $informations ): string
	{
		// Just return if no information name was passed.
		if (
			empty( $informations ) ||
			empty( $releaseName ) ||
			empty( $regexPattern )
		) return $regexPattern;

		foreach ( $informations as $information )
		{
			// Get information value
			$informationValue = $this->get( $information );
			// Get date as value if looking for "daymonth" or "month" (ebooks,imgset, sports)
			if ( str_contains( $information, 'month' ) || str_contains( $information, 'date' ) )
				$informationValue = $this->get( 'date' );

			// Only do something if it's not empty
			if (
				!isset( $informationValue ) ||
				$informationValue === '' ||
				$informationValue === false
			) continue;

			$attributes = [];

			switch( $information )
			{
				case 'audio':
					$attributes = $this->getAttributePatterns( self::AUDIO, $informationValue );
					break;

				case 'device':
					$attributes = $this->getAttributePatterns( self::DEVICE, $informationValue );
					break;

				case 'disc':
					$attributes[] = self::REGEX_DISC;
					break;

				case 'flags':
					foreach ( $informationValue as $flag )
					{
						if ( $flag === '3D' ) continue;

						// Keep edition names in game titles without removing them from the parsed flags.
						if ( $this->get( 'type' ) === 'Game' && in_array( $flag, [
							'Portable', 'Remastered', 'Complete', 'Deluxe Edition', 'Special Edition', 'Limited'
						], true ) ) continue;

						$attributes[] = self::FLAGS[ $flag ];
					}
					break;

				case 'format':
					$attributes = $this->getAttributePatterns( self::FORMAT, $informationValue );
					break;

				case 'group':
					$attributes[] = preg_quote( $informationValue, '/' );
					break;

				case 'year':
					$attributes[] = $informationValue;
					break;

				case 'language':
					// Get first parsed language code
					$language_code = array_key_first( $informationValue );
					$attributes[] = self::LANGUAGES[ $language_code ];
					break;

				case 'os':
					$attributes = $this->getAttributePatterns( self::OS, $informationValue );
					break;

				case 'resolution':
					$attributes[] = self::RESOLUTION[ $informationValue ];
					break;

				case 'regex_date':
					// Replace all ( with (?: for non capturing
					$attributes[] = preg_replace( '/\((?!\?)/ix', '(?:', self::REGEX_DATE );
					break;

				case 'regex_date_monthname':
					// Replace all ( with (?: for non capturing
					$regex_date_monthname = preg_replace( '/\((?!\?)/ix', '(?:', self::REGEX_DATE_MONTHNAME );
					// Get monthname pattern
					$regex_date_monthname = str_replace( '%monthname%', self::MONTHS[ $informationValue->format( 'n' ) ], $regex_date_monthname );
					$attributes[] = $regex_date_monthname;

					break;

				case 'source':
					$attributes = $this->getAttributePatterns( self::SOURCE, $informationValue );
					break;
			}

			// Loop attributes if not empty and preg replace to cleanup
			if ( empty( $attributes ) ) continue;

			$values = '';
			foreach ( $attributes as $attribute )
			{
				foreach ( (array) $attribute as $value )
				{
					// Exception for OS
					if ( $information === 'os' )
						$value = '(?:for[._-])?' . $value;

					// Leave the separator before the group for the enclosing title pattern.
					if ( str_ends_with( $value, '$' ) )
						$value = substr( $value, 0, -1 ) . '(?=-(?:[\w.]+-)?[\w.]+$)';

					// Put to values and separate by | if needed.
					$values = !empty( $values ) ? $values . '|' . $value : $value;
				}
			}

			// Replace found values in regex pattern
			$regexPattern = str_replace( '%' . $information . '%', $values, $regexPattern );
		}

		return $regexPattern;
	}

	/**
	 * Resolve conflicting attributes after the release type and title are known.
	 */
	private function cleanupAttributes(): void
	{
		$type = strtolower( $this->get( 'type' ) );

		if ( $type === 'movie' || $type === 'tv' )
		{
			if (
				!empty( $this->get( 'source' ) ) &&
				!empty( $this->get( 'format' ) ) &&
				!empty( $this->get( 'resolution' ) ) &&
				$this->get( 'source' ) == $this->get( 'format' )
			)
			{
				$this->set( 'format', null );
			}
		}

		if ( $type === 'movie' )
		{
			// Remove version if it's a movie (falsely parsed from release name)
			if ( $this->get( 'version' ) !== null )
			{
				$this->set( 'version', null );
			}
		}
		else if ( $type === 'app' )
		{
			// Remove audio if it's an App (falsely parsed from release name)
			if ( $this->get( 'audio' ) !== null )
			{
				$this->set( 'audio', null );
			}

			// Remove source if it's inside title
			if ( $this->get( 'source' ) !== null && str_contains( $this->get( 'title' ), $this->get( 'source' ) ) )
			{
				$this->set( 'source', null );
			}
		}
		else if ( $type === 'game' )
		{
			$this->removeFlag( 'Anime' );
		}
		else if ( $type === 'ebook' )
		{
			if ( $this->get( 'format' ) === 'Hybrid' )
				$this->removeFlag( 'Hybrid' );
		}
		else if ( $type === 'music' )
		{
			// Remove episode and season from music release, falsely parsed
			if ( $this->get( 'episode' ) !== null ) $this->set( 'episode', null );
			if ( $this->get( 'season' ) !== null ) $this->set( 'season', null );
		}
		// Remove flags from bookware, parsed stuff always part of title
		else if ( $type === 'bookware' )
		{
			$this->set( 'flags', null );
		}

		if ( $type === 'movie' || $type === 'xxx' || $type === 'tv' )
		{
			// CHange source DVD to format DVDR if no res and format given
			if (
				$this->get( 'source' ) === 'DVD' &&
				empty( $this->get( 'resolution' ) ) &&
				empty( $this->get( 'format' ) )
			)
			{
				$this->set( 'format', 'DVDR' );
				$this->set( 'source', null );
			}
		}

		if ( $type !== 'app' && $type !== 'game' )
			$this->removeFlag( 'TRAiNER' );

		// Keep the DC flag until title parsing has stripped the abbreviation.
		if ( $this->get( 'device' ) === 'Sega Dreamcast' )
			$this->removeFlag( 'Directors Cut' );
	}

	private function removeFlag( string $flagName ): void
	{
		$flags = $this->get( 'flags' );
		if ( !$flags ) return;
		if ( ( $key = array_search( $flagName, $flags ) ) !== false )
		{
			unset( $flags[ $key ] );
			$this->set( 'flags', $flags );
		}
	}

	private function sanitize( string $text ): string
	{
		$text = str_replace( [ '_', '.' ], ' ', trim( $text, '-' ) );
		$text = trim( preg_replace( '/\s{2,}/', ' ', $text ) );

		// Preserve single words and abbreviations with numbers, such as FORMULA 1.
		if ( str_contains( $text, ' ' ) && preg_match( '/^[A-Z -]+$/', $text ) )
			$text = ucwords( strtolower( $text ), ' -' );

		$type = $this->get( 'type' );
		$abbreviations = [ 'feat', 'ft', 'incl', '(incl', 'inkl', 'nr', 'st', 'pt', 'vol' ];
		if ( $type !== 'App' ) $abbreviations[] = 'vs';

		// Punctuate whole words so "vs" never splits a name such as Volkanovski.
		$words = explode( ' ', $text );
		foreach ( $words as $index => $word )
		{
			if ( in_array( strtolower( $word ), $abbreviations, true ) )
				$words[ $index ] .= '.';
		}

		$text = implode( ' ', $words );
		if ( $type === 'XXX' ) $text = preg_replace( '/ (com|net|pl)(?= |$)/i', '.$1', $text );
		return $text;
	}

	public function get( string $name = 'all' ): string|int|DateTime|array|null
	{
		// Check if var exists
		if ( isset( $this->data[ $name ] ) )
		{
			return $this->data[ $name ];
		}
		// deprecated: Return all values
		else if ( $name === 'all' )
		{
			return $this->data;
		}

		return null;
	}

	public function getAll(): array {
		return $this->data;
	}

	private function set( string $name, string|int|DateTime|array|null $value ): void
	{
		// Check if array key alerady exists, so we don't create a new one
		if ( !array_key_exists( $name, $this->data ) ) return;

		$value = is_array( $value ) && empty( $value ) ? null : $value;
		$this->data[ $name ] = $value;
	}

	public function has( string $name = '' ): bool
	{
		return $name && $this->get( $name ) !== null;
	}
}
