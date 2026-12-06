<?php
/**
 * Non Static Magic Sniff test file
 *
 * @package PHPCompatibility
 */


/**
 * Non Static Magic Sniff tests
 *
 * @uses BaseSniffTest
 * @package PHPCompatibility
 * @author Jansen Price <jansen.price@gmail.com>
 */
class NonStaticMagicMethodsSniffTest extends BaseSniffTest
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

        $this->_sniffFile = $this->sniffFile('sniff-examples/nonstatic_magic_methods.php');
    }

    /**
     * testCorrectImplementation
     *
     * @return void
     */
    public function testCorrectImplementation()
    {
        $this->assertNoViolation($this->_sniffFile, 5);
        $this->assertNoViolation($this->_sniffFile, 14);
        $this->assertNoViolation($this->_sniffFile, 15);
    }

    /**
     * testClassWithPrivateMagicMethods
     *
     * @return void
     */
    public function testClassWithPrivateMagicMethods()
    {
        $this->assertError($this->_sniffFile, 24, "Visibility for magic method __get must be public. Found: private");
        $this->assertError($this->_sniffFile, 25, "Visibility for magic method __set must be public. Found: private");
        $this->assertError($this->_sniffFile, 26, "Visibility for magic method __isset must be public. Found: private");
        $this->assertError($this->_sniffFile, 27, "Visibility for magic method __unset must be public. Found: private");
        $this->assertError($this->_sniffFile, 28, "Visibility for magic method __call must be public. Found: private");
    }

    /**
     * testClassWithProtectedMagicMethods
     *
     * @return void
     */
    public function testClassWithProtectedMagicMethods()
    {
        $this->assertError($this->_sniffFile, 33, "Visibility for magic method __get must be public. Found: protected");
        $this->assertError($this->_sniffFile, 34, "Visibility for magic method __set must be public. Found: protected");
        $this->assertError($this->_sniffFile, 35, "Visibility for magic method __isset must be public. Found: protected");
        $this->assertError($this->_sniffFile, 36, "Visibility for magic method __unset must be public. Found: protected");
        $this->assertError($this->_sniffFile, 37, "Visibility for magic method __call must be public. Found: protected");
    }

    /**
     * testClassWithStaticMagicMethods
     *
     * @return void
     */
    public function testClassWithStaticMagicMethods()
    {
        $this->assertError($this->_sniffFile, 42, "Magic method __get cannot be defined as static.");
        $this->assertError($this->_sniffFile, 43, "Magic method __set cannot be defined as static.");
        $this->assertError($this->_sniffFile, 44, "Magic method __isset cannot be defined as static.");
        $this->assertError($this->_sniffFile, 45, "Magic method __unset cannot be defined as static.");
        $this->assertError($this->_sniffFile, 46, "Magic method __call cannot be defined as static.");
    }

    /**
     * testClassWithStaticPublicMagicMethod
     *
     * @return void
     */
    public function testClassWithStaticPublicMagicMethod()
    {
        $this->assertError($this->_sniffFile, 51, "Magic method __get cannot be defined as static.");
        $this->assertError($this->_sniffFile, 56, "Magic method __get cannot be defined as static.");
    }

    /**
     * testClassWithPrivateStaticMagicMethod
     *
     * @return void
     */
    public function testClassWithPrivateStaticMagicMethod()
    {
        $this->assertError($this->_sniffFile, 61, "Visibility for magic method __get must be public. Found: private, Magic method __get cannot be defined as static.");
        $this->assertError($this->_sniffFile, 66, "Visibility for magic method __get must be public. Found: private, Magic method __get cannot be defined as static.");
    }

    /**
     * testClassWithProtectedStaticMagicMethod
     *
     * @return void
     */
    public function testClassWithProtectedStaticMagicMethod()
    {
        $this->assertError($this->_sniffFile, 71, "Visibility for magic method __get must be public. Found: protected, Magic method __get cannot be defined as static.");
        $this->assertError($this->_sniffFile, 76, "Visibility for magic method __get must be public. Found: protected, Magic method __get cannot be defined as static.");
    }

    /**
     * testClassWithPrivateStaticMagicMethodAndWhitespace
     *
     * @return void
     */
    public function testClassWithPrivateStaticMagicMethodAndWhitespace()
    {
        $this->assertError($this->_sniffFile, 83, "Visibility for magic method __get must be public. Found: private, Magic method __get cannot be defined as static.");
    }

    /**
     * testCorrectInterface
     *
     * @return void
     */
    public function testCorrectInterface()
    {
        $this->assertNoViolation($this->_sniffFile, 89);
        $this->assertNoViolation($this->_sniffFile, 98);
    }

    /**
     * testInterfaceWithPrivateMagicMethod
     *
     * @return void
     */
    public function testInterfaceWithPrivateMagicMethod()
    {
        $this->assertError($this->_sniffFile, 109, "Visibility for magic method __get must be public. Found: private");
    }
}