<?php
/**
 * Base sniff test class file
 *
 * @package PHPCompatibility
 */

/**
 * BaseSniffTest
 *
 * Adds PHPCS sniffing logic and custom assertions for PHPCS errors and 
 * warnings
 *
 * @uses PHPUnit_Framework_TestCase
 * @package PHPCompatibility
 * @author Jansen Price <jansen.price@gmail.com>
 */
class BaseSniffTest extends PHPUnit_Framework_TestCase
{
    /**
     * The PHP_CodeSniffer object used for testing.
     *
     * @var PHP_CodeSniffer
     */
    protected static $phpcs = null;

    /**
     * Sets up this unit test.
     *
     * @return void
     */
    protected function setUp()
    {
        \PHP_CodeSniffer\Config::setConfigData('testVersion', null, true);
    }

    /**
     * Tear down after each test
     *
     * @return void
     */
    public function tearDown()
    {
        \PHP_CodeSniffer\Config::setConfigData('testVersion', null, true);
    }

    /**
     * Sniff a file and return resulting file object
     *
     * @param string $filename Filename to sniff
     * @param string $targetPhpVersion Value of 'testVersion' to set on PHPCS object
     * @return PHP_CodeSniffer_File File object
     */
    public function sniffFile($filename, $targetPhpVersion=null)
    {
        if ($targetPhpVersion !== null) {
            \PHP_CodeSniffer\Config::setConfigData('testVersion', $targetPhpVersion, true);
        }
        $filename = realpath(dirname(__FILE__) . DIRECTORY_SEPARATOR . $filename);
        try {
            $config = new \PHP_CodeSniffer\Config();
            $config->cache = false;
            $config->standards = array(dirname(__DIR__));
            $sniffs = array();
            foreach (array('DefaultTimezoneRequired', 'DeprecatedFunctions', 'DeprecatedIniDirectives', 'DeprecatedNewReference', 'ForbiddenBreakContinueVariableArguments', 'ForbiddenCallTimePassByReference', 'ForbiddenNamesAsInvokedFunctions', 'ForbiddenNames', 'LongArrays', 'NewClasses', 'NewFunctions', 'NewIniDirectives', 'NewKeywords', 'NewLanguageConstructs', 'NonStaticMagicMethods', 'ParameterShadowSuperGlobals', 'PregReplaceEModifier', 'RemovedExtensions', 'RemovedHashAlgorithms') as $sniff) {
                $sniffs[] = 'PHPCompatibility.PHP.' . $sniff;
            }
            $config->sniffs = $sniffs;
            $config->ignored = array();
            $ruleset = new \PHP_CodeSniffer\Ruleset($config);
            $phpcsFile = new \PHP_CodeSniffer\Files\LocalFile($filename, $ruleset, $config);
            $phpcsFile->process();
            static $diagnosticFiles = array();
            $diagnosticClass = get_class($this);
            if (in_array($diagnosticClass, array('NonStaticMagicMethodsSniffTest', 'RemovedExtensionsSniffTest', 'RemovedHashAlgorithmsSniffTest'), true) && !isset($diagnosticFiles[$filename])) {
                $diagnosticFiles[$filename] = true;
                fwrite(STDERR, 'MIGRATION_FILE ' . json_encode(array('class' => $diagnosticClass, 'errors' => $this->gatherErrors($phpcsFile), 'warnings' => $this->gatherWarnings($phpcsFile))) . "\n");
            }
        } catch (Exception $e) {
            $this->fail('An unexpected exception has been caught: ' . $e->getMessage());
            return false;
        }
        return $phpcsFile;
    }

    /**
     * Assert a PHPCS error on a particular line number
     *
     * @param PHP_CodeSniffer_File $file Codesniffer file object
     * @param int $lineNumber Line number
     * @param string $expectedMessage Expected error message (assertContains)
     * @return bool
     */
    public function assertError(PHP_CodeSniffer_File $file, $lineNumber, $expectedMessage)
    {
        $errors = $this->gatherErrors($file);

        if (!isset($errors[$lineNumber])) {
            $other = $this->gatherWarnings($file);
            fwrite(STDERR, 'MIGRATION_DIAGNOSTIC ' . json_encode(array('case' => get_class($this) . '::' . $this->getName(), 'line' => $lineNumber, 'expected' => $expectedMessage, 'alternate' => isset($other[$lineNumber]) ? $other[$lineNumber] : array())) . "\n");
            throw new Exception("Expected error '$expectedMessage' on line number $lineNumber, but none found.");
        }

        $foundExpectedMessage = false;
        $insteadFoundMessages = array();

        // Concat any error messages so we can do an assertContains
        foreach ($errors[$lineNumber] as $error) {
            $insteadFoundMessages[] = $error['message'];
        }

        $insteadMessagesString = implode(', ', $insteadFoundMessages);
        if (strpos($insteadMessagesString, $expectedMessage) === false) {
            $observed = $this->showViolations($file);
            fwrite(STDERR, 'MIGRATION_SAME ' . json_encode(array('case' => get_class($this) . '::' . $this->getName(), 'line' => $lineNumber, 'expected' => $expectedMessage, 'errors' => isset($observed['errors'][$lineNumber]) ? $observed['errors'][$lineNumber] : array(), 'warnings' => isset($observed['warnings'][$lineNumber]) ? $observed['warnings'][$lineNumber] : array())) . "\n");
        }
        return $this->assertContains(
            $expectedMessage, $insteadMessagesString,
            "Expected error message '$expectedMessage' on line $lineNumber not found. Instead found: $insteadMessagesString."
        );
    }

    /**
     * Assert a PHPCS warning on a particular line number
     *
     * @param PHP_CodeSniffer_File $file Codesniffer file object
     * @param int $lineNumber Line number
     * @param string $expectedMessage Expected message (assertContains)
     * @return bool
     */
    public function assertWarning(PHP_CodeSniffer_File $file, $lineNumber, $expectedMessage)
    {
        $warnings = $this->gatherWarnings($file);

        if (!isset($warnings[$lineNumber])) {
            $other = $this->gatherErrors($file);
            fwrite(STDERR, 'MIGRATION_DIAGNOSTIC ' . json_encode(array('case' => get_class($this) . '::' . $this->getName(), 'line' => $lineNumber, 'expected' => $expectedMessage, 'alternate' => isset($other[$lineNumber]) ? $other[$lineNumber] : array())) . "\n");
            throw new Exception("Expected warning '$expectedMessage' on line number $lineNumber, but none found.");
        }

        $foundExpectedMessage = false;
        $insteadFoundMessages = array();

        // Concat any error messages so we can do an assertContains
        foreach ($warnings[$lineNumber] as $warning) {
            $insteadFoundMessages[] = $warning['message'];
        }

        $insteadMessagesString = implode(', ', $insteadFoundMessages);
        if (strpos($insteadMessagesString, $expectedMessage) === false) {
            $observed = $this->showViolations($file);
            fwrite(STDERR, 'MIGRATION_SAME ' . json_encode(array('case' => get_class($this) . '::' . $this->getName(), 'line' => $lineNumber, 'expected' => $expectedMessage, 'errors' => isset($observed['errors'][$lineNumber]) ? $observed['errors'][$lineNumber] : array(), 'warnings' => isset($observed['warnings'][$lineNumber]) ? $observed['warnings'][$lineNumber] : array())) . "\n");
        }
        return $this->assertContains(
            $expectedMessage, $insteadMessagesString,
            "Expected warning message '$expectedMessage' on line $lineNumber not found. Instead found: $insteadMessagesString."
        );
    }

    /**
     * Assert no violation (warning or error) on a given line number
     *
     * @param PHP_CodeSniffer_File $file Codesniffer File object
     * @param mixed $lineNumber Line number
     * @return bool
     */
    public function assertNoViolation(PHP_CodeSniffer_File $file, $lineNumber = 0)
    {
        $errors   = $this->gatherErrors($file);
        $warnings = $this->gatherWarnings($file);

        if (!count($errors) && !count($warnings)) {
            return $this->assertTrue(true);
        }

        if ($lineNumber == 0) {
            $allMessages = $errors + $warnings;
            // TODO: Update the fail message to give the tester some 
            // indication of what the errors or warnings were
            return $this->assertEmpty($allMessages, 'Failed asserting no violations in file');
        }

        $encounteredMessages = array();
        if (isset($errors[$lineNumber])) {
            foreach ($errors[$lineNumber] as $error) {
                $encounteredMessages[] = 'ERROR: ' . $error['message'];
            }
        }

        if (isset($warnings[$lineNumber])) {
            foreach ($warnings[$lineNumber] as $warning) {
                $encounteredMessages[] = 'WARNING: ' . $warning['message'];
            }
        }

        if (!count($encounteredMessages)) {
            return $this->assertTrue(true);
        }

        $failMessage = "Failed asserting no standards violation on line $lineNumber: "
            . implode(', ', $encounteredMessages);

        $this->assertEmpty($encounteredMessages, $failMessage);
    }

    /**
     * Show violations in file by line number
     * 
     * This is useful for debugging sniffs on a file
     *
     * @param PHP_CodeSniffer_File $file Codesniffer file object
     * @return void
     */
    public function showViolations(PHP_CodeSniffer_File $file)
    {
        $violations = array(
            'errors'   => $this->gatherErrors($file),
            'warnings' => $this->gatherWarnings($file),
        );

        return $violations;
    }

    /**
     * Gather all error messages by line number from phpcs file result
     *
     * @param PHP_CodeSniffer_File $file Codesniffer File object
     * @return array
     */
    public function gatherErrors(PHP_CodeSniffer_File $file)
    {
        $foundErrors = $file->getErrors();

        $allErrors = array();
        foreach ($foundErrors as $line => $lineErrors) {
            foreach ($lineErrors as $column => $errors) {
                foreach ($errors as $error) {

                    if (!isset($allErrors[$line])) {
                        $allErrors[$line] = array();
                    }

                    $allErrors[$line][] = $error;
                }
            }
        }

        return $allErrors;
    }

    /**
     * Gather all warning messages by line number from phpcs file result
     *
     * @param PHP_CodeSniffer_File $file Codesniffer File object
     * @return array
     */
    public function gatherWarnings(PHP_CodeSniffer_File $file)
    {
        $foundWarnings = $file->getWarnings();

        $allWarnings = array();
        foreach ($foundWarnings as $line => $lineWarnings) {
            foreach ($lineWarnings as $column => $warnings) {
                foreach ($warnings as $warning) {

                    if (!isset($allWarnings[$line])) {
                        $allWarnings[$line] = array();
                    }

                    $allWarnings[$line][] = $warning;
                }
            }
        }

        return $allWarnings;
    }
}