<?php
/**
 * Long Arrays Sniff test file
 *
 * @package PHPCompatibility
 */


/**
 * Long Arrays Sniff tests
 *
 * @uses BaseSniffTest
 * @package PHPCompatibility
 * @author Jansen Price <jansen.price@gmail.com>
 */
class LongArraysSniffTest extends BaseSniffTest
{
    /**
     * Sniffed file
     *
     * @var PHP_CodeSniffer_File
     */
    protected $_sniffFile;

    /**
     * setUp
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();

        $this->_sniffFile = $this->sniffFile('sniff-examples/long_arrays.php');
    }

    /**
     * Test http post vars
     *
     * @return void
     */
    public function testHttpPostVars()
    {
        $this->assertError($this->_sniffFile, 3, "Global variable '\$HTTP_POST_VARS' is deprecated since PHP 5.3 and removed since PHP 5.4; Use \$_POST instead");
    }

    /**
     * testHttpGetVars
     *
     * @return void
     */
    public function testHttpGetVars()
    {
        $this->assertError($this->_sniffFile, 4, "Global variable '\$HTTP_GET_VARS' is deprecated since PHP 5.3 and removed since PHP 5.4; Use \$_GET instead");
    }

    /**
     * testHttpEnvVars
     *
     * @return void
     */
    public function testHttpEnvVars()
    {
        $this->assertError($this->_sniffFile, 5, "Global variable '\$HTTP_ENV_VARS' is deprecated since PHP 5.3 and removed since PHP 5.4; Use \$_ENV instead");
    }

    /**
     * testHttpServerVars
     *
     * @return void
     */
    public function testHttpServerVars()
    {
        $this->assertError($this->_sniffFile, 6, "Global variable '\$HTTP_SERVER_VARS' is deprecated since PHP 5.3 and removed since PHP 5.4; Use \$_SERVER instead");
    }

    /**
     * testHttpCookieVars
     *
     * @return void
     */
    public function testHttpCookieVars()
    {
        $this->assertError($this->_sniffFile, 7, "Global variable '\$HTTP_COOKIE_VARS' is deprecated since PHP 5.3 and removed since PHP 5.4; Use \$_COOKIE instead");
    }

    /**
     * testHttpCookieVars
     *
     * @return void
     */
    public function testHttpSessionVars()
    {
        $this->assertError($this->_sniffFile, 8, "Global variable '\$HTTP_SESSION_VARS' is deprecated since PHP 5.3 and removed since PHP 5.4; Use \$_SESSION instead");
    }

    /**
     * testHttpPostFiles
     *
     * @return void
     */
    public function testHttpPostFiles()
    {
        $this->assertError($this->_sniffFile, 9, "Global variable '\$HTTP_POST_FILES' is deprecated since PHP 5.3 and removed since PHP 5.4; Use \$_FILES instead");
    }

    /**
     * Test when sniffing for a testVersion config param
     *
     * @return void
     */
    public function testSpecificVersionTest()
    {
        $file = $this->sniffFile('sniff-examples/long_arrays.php', '5.2');
        $this->assertNoViolation($file, 3);

        $file = $this->sniffFile('sniff-examples/long_arrays.php', '5.3');
        $this->assertWarning($file, 3, "The use of long predefined variables has been deprecated in 5.3 and removed in 5.4; Found '\$HTTP_POST_VARS'");
    }
}