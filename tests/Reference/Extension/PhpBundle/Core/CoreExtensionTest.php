<?php

declare(strict_types=1);
/**
 * This file is part of the PHP_CompatInfoDB package.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Bartlett\CompatInfoDb\Tests\Reference\Extension\PhpBundle\Core;

use Bartlett\CompatInfoDb\Tests\Reference\GenericTestCase;

/**
 * Unit tests for PHP_CompatInfo_Db, core extension Reference
 *
 * @since Release 3.0.0RC1 of PHP_CompatInfo
 * @since Release 1.0.0alpha1 of PHP_CompatInfo_Db
 * @author Laurent Laville
 * @author Remi Collet
 */
final class CoreExtensionTest extends GenericTestCase
{
    /**
     * @inheritDoc
     */
    public static function setUpBeforeClass(): void
    {
        self::$optionalconstants = [
            'ZEND_VERIFY_TYPE_INFERENCE',
            // Not real constant
            '__CLASS__',
            '__FILE__',
            '__FUNCTION__',
            '__LINE__',
            '__COMPILER_HALT_OFFSET__',
            '__DIR__',
            '__METHOD__',
            '__NAMESPACE__',
            '__TRAIT__',
            '__PROPERTY__',
            // @link https://github.com/llaville/php-compatinfo-db/issues/147
            'PHP_BUILD_PROVIDER',
        ];
        self::$ignoredconstants = [
            // add by swig framework as core constant
            'swig_runtime_data_type_pointer',
        ];
        self::$ignoredfunctions = [
            // Provided by PHP/CodeCoverage/Util.php when not available in PHP
            // So no reliable check for this one
            'trait_exists',
        ];
        self::$optionalcfgs = [
            // Requires --enable-zend-multibyte
            'zend.detect_unicode',
            'zend.multibyte',
            // Requires --enable-zend-signal since 8.4.0-alpha1
            // see commit https://github.com/php/php-src/commit/bf7be07e7dd4cb02fe5fdc171f34183c103ff8e5
            'zend.signal_check',
            // was introduced by commit https://github.com/php/php-src/commit/716de0cff539f46294ef70fe75d548cd66766370
            // available since PHP 8.0.28, 8.1.17RC1, 8.2.4RC1
            'max_multipart_body_parts',
        ];
        if (PATH_SEPARATOR == ':') {
            self::$optionalcfgs = array_merge(
                self::$optionalcfgs,
                [
                    'windows.show_crt_warning',
                ],
            );
            self::$optionalconstants = array_merge(
                self::$optionalconstants,
                [
                    // Win32 Only
                    'PHP_WINDOWS_VERSION_MAJOR',
                    'PHP_WINDOWS_VERSION_MINOR',
                    'PHP_WINDOWS_VERSION_BUILD',
                    'PHP_WINDOWS_VERSION_PLATFORM',
                    'PHP_WINDOWS_VERSION_SP_MAJOR',
                    'PHP_WINDOWS_VERSION_SP_MINOR',
                    'PHP_WINDOWS_VERSION_SUITEMASK',
                    'PHP_WINDOWS_VERSION_PRODUCTTYPE',
                    'PHP_WINDOWS_NT_DOMAIN_CONTROLLER',
                    'PHP_WINDOWS_NT_SERVER',
                    'PHP_WINDOWS_NT_WORKSTATION',
                ],
            );
        } else {
            self::$optionalconstants = array_merge(
                self::$optionalconstants,
                [
                    // Non Windows only
                    'PHP_MANDIR',
                ],
            );
        }
        if (php_sapi_name() != 'cli') {
            array_push(self::$optionalconstants, 'STDIN', 'STDOUT', 'STDERR');
        }

        self::$optionalfunctions = [
            'empty',
            'isset',
            'list',
            // Requires ZTS
            'zend_thread_id',
        ];

        // special classes
        self::$optionalclasses = [
            'parent',
            'static',
            'self',
        ];

        self::$optionalinterfaces = [
            'Stringable',
        ];

        self::$optionalmethods = [
            'Closure::__invoke',
            'Generator::__wakeup',
        ];

        parent::setUpBeforeClass();
    }
}
