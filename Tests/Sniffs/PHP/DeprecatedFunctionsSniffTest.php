<?php
/**
 * Deprecated functions sniff test file
 *
 * @package PHPCompatibility
 */


/**
 * Deprecated functions sniff tests
 *
 * @uses BaseSniffTest
 * @package PHPCompatibility
 * @author Jansen Price <jansen.price@gmail.com>
 */
class DeprecatedFunctionsSniffTest extends BaseSniffTest
{
    /**
     * Test call user method
     *
     * @return void
     */
    public function testCallUserMethod()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 3, 'Function call_user_method() is deprecated since PHP 5.3 and removed since PHP 7.0; Use call_user_func() instead');
    }

    /**
     * Test call user method array
     *
     * @return void
     */
    public function testCallUserMethodArray()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 4, 'Function call_user_method_array() is deprecated since PHP 5.3 and removed since PHP 7.0; Use call_user_func_array() instead');
    }

    /**
     * Test define syslog variables
     *
     * @return void
     */
    public function testDefineSyslogVariables()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');
        $this->assertError($file, 5, 'Function define_syslog_variables() is deprecated since PHP 5.3 and removed since PHP 5.4');
    }

    /**
     * Test dl
     *
     * @return void
     */
    public function testDl()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 6, 'Function dl() is deprecated since PHP 5.3');
    }

    /**
     * Test ereg
     *
     * @return void
     */
    public function testEreg()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 7, 'Function ereg() is deprecated since PHP 5.3 and removed since PHP 7.0; Use preg_match() instead');
    }

    /**
     * Test ereg_replace
     *
     * @return void
     */
    public function testEregReplace()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 8, 'Function ereg_replace() is deprecated since PHP 5.3 and removed since PHP 7.0; Use preg_replace() instead');
    }

    /**
     * Test eregi
     *
     * @return void
     */
    public function testEregi()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 9, 'Function eregi() is deprecated since PHP 5.3 and removed since PHP 7.0; Use preg_match() instead');
    }

    /**
     * Test eregi_replace
     *
     * @return void
     */
    public function testEregiReplace()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 10, 'Function eregi_replace() is deprecated since PHP 5.3 and removed since PHP 7.0; Use preg_replace() instead');
    }

    /**
     * Test import_request_variables
     *
     * @return void
     */
    public function testImportRequestVariables()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 11, 'Function import_request_variables() is deprecated since PHP 5.3 and removed since PHP 5.4');
    }

    /**
     * Test mcrypt_generic_end
     *
     * @return void
     */
    public function testMcryptGenericEnd()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 12, 'Function mcrypt_generic_end() is deprecated since PHP 5.3 and removed since PHP 7.0; Use mcrypt_generic_deinit() instead');
    }

    /**
     * Test mysql_db_query
     *
     * @return void
     */
    public function testMysqlDbQuery()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 13, 'Function mysql_db_query() is deprecated since PHP 5.3 and removed since PHP 7.0; Use mysqli::select_db() and mysqli::query() instead');
    }

    /**
     * Test mysql_escape_string
     *
     * @return void
     */
    public function testMysqlEscapeString()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 14, 'Function mysql_escape_string() is deprecated since PHP 5.3 and removed since PHP 7.0; Use mysqli::real_escape_string() instead');
    }

    /**
     * Test mysql_list_dbs
     *
     * @return void
     */
    public function testMysqlListDbs()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 15, 'Function mysql_list_dbs() is deprecated since PHP 5.4 and removed since PHP 7.0');
    }

    /**
     * Test mysqli_bind_param
     *
     * @return void
     */
    public function testMysqliBindParam()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 16, 'Function mysqli_bind_param() is deprecated since PHP 5.3 and removed since PHP 5.4; Use mysqli_stmt::bind_param() instead');
    }

    /**
     * Test mysqli_bind_result
     *
     * @return void
     */
    public function testMysqliBindResult()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 17, 'Function mysqli_bind_result() is deprecated since PHP 5.3 and removed since PHP 5.4; Use mysqli_stmt::bind_result() instead');
    }

    /**
     * Test mysqli_client_encoding
     *
     * @return void
     */
    public function testMysqliClientEncoding()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 18, 'Function mysqli_client_encoding() is deprecated since PHP 5.3 and removed since PHP 5.4; Use mysqli::character_set_name() instead');
    }

    /**
     * Test mysqli_fetch
     *
     * @return void
     */
    public function testMysqliFetch()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 19, 'Function mysqli_fetch() is deprecated since PHP 5.3 and removed since PHP 5.4; Use mysqli_stmt::fetch() instead');
    }

    /**
     * Test mysqli_param_count
     *
     * @return void
     */
    public function testMysqliParamCount()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 20, 'Function mysqli_param_count() is deprecated since PHP 5.3 and removed since PHP 5.4; Use mysqli_stmt_param_count() instead');
    }

    /**
     * Test mysqli_get_metadata
     *
     * @return void
     */
    public function testMysqliGetMetadata()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 21, 'Function mysqli_get_metadata() is deprecated since PHP 5.3 and removed since PHP 5.4; Use mysqli_stmt::result_metadata() instead');
    }

    /**
     * Test mysqli_send_long_data
     *
     * @return void
     */
    public function testMysqliSendLongData()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 22, 'Function mysqli_send_long_data() is deprecated since PHP 5.3 and removed since PHP 5.4; Use mysqli_stmt::send_long_data() instead');
    }

    /**
     * Test magic_quotes_runtime
     *
     * @return void
     */
    public function testMagicQuotesRuntime()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 23, 'Function magic_quotes_runtime() is deprecated since PHP 5.3 and removed since PHP 7.0');
    }

    /**
     * Test session_register
     *
     * @return void
     */
    public function testSessionRegister()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 24, 'Function session_register() is deprecated since PHP 5.3 and removed since PHP 5.4; Use $_SESSION instead');
    }

    /**
     * Test session_unregister
     *
     * @return void
     */
    public function testSessionUnregister()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 25, 'Function session_unregister() is deprecated since PHP 5.3 and removed since PHP 5.4; Use $_SESSION instead');
    }

    /**
     * Test session_is_registered
     *
     * @return void
     */
    public function testSessionIsRegistered()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 26, 'Function session_is_registered() is deprecated since PHP 5.3 and removed since PHP 5.4; Use $_SESSION instead');
    }

    /**
     * Test set_magic_quotes_runtime
     *
     * @return void
     */
    public function testSetMagicQuotesRuntime()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 27, 'Function set_magic_quotes_runtime() is deprecated since PHP 5.3 and removed since PHP 7.0');
    }

    /**
     * Test set_socket_blocking
     *
     * @return void
     */
    public function testSetSocketBlocking()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 28, 'Function set_socket_blocking() is deprecated since PHP 5.3 and removed since PHP 7.0; Use stream_set_blocking() instead');
    }

    /**
     * Test split
     *
     * @return void
     */
    public function testSplit()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 29, 'Function split() is deprecated since PHP 5.3 and removed since PHP 7.0; Use preg_split() instead');
    }

    /**
     * Test spliti
     *
     * @return void
     */
    public function testSpliti()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 30, 'Function spliti() is deprecated since PHP 5.3 and removed since PHP 7.0; Use preg_split() instead');
    }

    /**
     * Test sql_regcase
     *
     * @return void
     */
    public function testSqlRegcase()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 31, 'Function sql_regcase() is deprecated since PHP 5.3 and removed since PHP 7.0');
    }

    /**
     * Test php_logo_guid
     *
     * @return void
     */
    public function testPhpLogoGuid()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 32, 'Function php_logo_guid() is removed since PHP 5.5');
    }

    /**
     * Test php_egg_logo_guid
     *
     * @return void
     */
    public function testPhpEggLogoGuid()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 33, 'Function php_egg_logo_guid() is removed since PHP 5.5');
    }

    /**
     * Test php_real_logo_guid
     *
     * @return void
     */
    public function testPhpRealLogoGuid()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 34, 'Function php_real_logo_guid() is removed since PHP 5.5');
    }

    /**
     * Test zend_logo_guid
     *
     * @return void
     */
    public function testZendLogoGuid()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 35, 'Function zend_logo_guid() is removed since PHP 5.5');
    }

    /**
     * Test datefmt_set_timezone_id
     *
     * @return void
     */
    public function testDateFmtSetTimezone()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 36, 'Function datefmt_set_timezone_id() is deprecated since PHP 5.5 and removed since PHP 7.0; Use IntlDateFormatter::setTimeZone() instead');
    }

    /**
     * Test mcrypt_ecb
     *
     * @return void
     */
    public function testMcryptEcb()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 37, 'Function mcrypt_ecb() is deprecated since PHP 5.5 and removed since PHP 7.0');
    }

    /**
     * Test mcrypt_cbc
     *
     * @return void
     */
    public function testMcryptCbc()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 38, 'Function mcrypt_cbc() is deprecated since PHP 5.5 and removed since PHP 7.0');
    }

    /**
     * Test mcrypt_cfb
     *
     * @return void
     */
    public function testMcryptCfb()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 39, 'Function mcrypt_cfb() is deprecated since PHP 5.5 and removed since PHP 7.0');
    }

    /**
     * Test mcrypt_ofb
     *
     * @return void
     */
    public function testMcryptOfb()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertError($file, 40, 'Function mcrypt_ofb() is deprecated since PHP 5.5 and removed since PHP 7.0');
    }

    /**
     * Test ocibindbyname
     *
     * @return void
     */
    public function testOcibindbyname()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 41, 'Function ocibindbyname() is deprecated since PHP 5.4; Use oci_bind_by_name() instead');
    }

    /**
     * Test ocicancel
     *
     * @return void
     */
    public function testOcicancel()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 42, 'Function ocicancel() is deprecated since PHP 5.4; Use oci_cancel() instead');
    }

    /**
     * Test ocicloselob
     *
     * @return void
     */
    public function testOcicloselob()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 43, 'Function ocicloselob() is deprecated since PHP 5.4; Use OCI-Lob::close() instead');
    }

    /**
     * Test ocicollappend
     *
     * @return void
     */
    public function testOcicollappend()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 44, 'Function ocicollappend() is deprecated since PHP 5.4; Use OCI-Collection::append() instead');
    }

    /**
     * Test ocicollassign
     *
     * @return void
     */
    public function testOcicollassign()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 45, 'Function ocicollassign() is deprecated since PHP 5.4; Use OCI-Collection::assign() instead');
    }

    /**
     * Test ocicollassignelem
     *
     * @return void
     */
    public function testOcicollassignelem()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 46, 'Function ocicollassignelem() is deprecated since PHP 5.4; Use OCI-Collection::assignElem() instead');
    }

    /**
     * Test ocicollgetelem
     *
     * @return void
     */
    public function testOcicollgetelem()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 47, 'Function ocicollgetelem() is deprecated since PHP 5.4; Use OCI-Collection::getElem() instead');
    }

    /**
     * Test ocicollmax
     *
     * @return void
     */
    public function testOcicollmax()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 48, 'Function ocicollmax() is deprecated since PHP 5.4; Use OCI-Collection::max() instead');
    }

    /**
     * Test ocicollsize
     *
     * @return void
     */
    public function testOcicollsize()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 49, 'Function ocicollsize() is deprecated since PHP 5.4; Use OCI-Collection::size() instead');
    }

    /**
     * Test ocicolltrim
     *
     * @return void
     */
    public function testOcicolltrim()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 50, 'Function ocicolltrim() is deprecated since PHP 5.4; Use OCI-Collection::trim() instead');
    }

    /**
     * Test ocicolumnisnull
     *
     * @return void
     */
    public function testOcicolumnisnull()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 51, 'Function ocicolumnisnull() is deprecated since PHP 5.4; Use oci_field_is_null() instead');
    }

    /**
     * Test ocicolumnname
     *
     * @return void
     */
    public function testOcicolumnname()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 52, 'Function ocicolumnname() is deprecated since PHP 5.4; Use oci_field_name() instead');
    }

    /**
     * Test ocicolumnprecision
     *
     * @return void
     */
    public function testOcicolumnprecision()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 53, 'Function ocicolumnprecision() is deprecated since PHP 5.4; Use oci_field_precision() instead');
    }

    /**
     * Test ocicolumnscale
     *
     * @return void
     */
    public function testOcicolumnscale()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 54, 'Function ocicolumnscale() is deprecated since PHP 5.4; Use oci_field_scale() instead');
    }

    /**
     * Test ocicolumnsize
     *
     * @return void
     */
    public function testOcicolumnsize()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 55, 'Function ocicolumnsize() is deprecated since PHP 5.4; Use oci_field_size() instead');
    }

    /**
     * Test ocicolumntype
     *
     * @return void
     */
    public function testOcicolumntype()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 56, 'Function ocicolumntype() is deprecated since PHP 5.4; Use oci_field_type() instead');
    }

    /**
     * Test ocicolumntyperaw
     *
     * @return void
     */
    public function testOcicolumntyperaw()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 57, 'Function ocicolumntyperaw() is deprecated since PHP 5.4; Use oci_field_type_raw() instead');
    }

    /**
     * Test ocicommit
     *
     * @return void
     */
    public function testOcicommit()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 58, 'Function ocicommit() is deprecated since PHP 5.4; Use oci_commit() instead');
    }

    /**
     * Test ocidefinebyname
     *
     * @return void
     */
    public function testOcidefinebyname()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 59, 'Function ocidefinebyname() is deprecated since PHP 5.4; Use oci_define_by_name() instead');
    }

    /**
     * Test ocierror
     *
     * @return void
     */
    public function testOcierror()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 60, 'Function ocierror() is deprecated since PHP 5.4; Use oci_error() instead');
    }

    /**
     * Test ociexecute
     *
     * @return void
     */
    public function testOciexecute()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 61, 'Function ociexecute() is deprecated since PHP 5.4; Use oci_execute() instead');
    }

    /**
     * Test ocifetch
     *
     * @return void
     */
    public function testOcifetch()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 62, 'Function ocifetch() is deprecated since PHP 5.4; Use oci_fetch() instead');
    }

    /**
     * Test ocifetchinto
     *
     * @return void
     */
    public function testOcifetchinto()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 63, 'Function ocifetchinto() is deprecated since PHP 5.4');
    }

    /**
     * Test ocifetchstatement
     *
     * @return void
     */
    public function testOcifetchstatement()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 64, 'Function ocifetchstatement() is deprecated since PHP 5.4; Use oci_fetch_all() instead');
    }

    /**
     * Test ocifreecollection
     *
     * @return void
     */
    public function testOcifreecollection()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 65, 'Function ocifreecollection() is deprecated since PHP 5.4; Use OCI-Collection::free() instead');
    }

    /**
     * Test ocifreecursor
     *
     * @return void
     */
    public function testOcifreecursor()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 66, 'Function ocifreecursor() is deprecated since PHP 5.4; Use oci_free_statement() instead');
    }

    /**
     * Test ocifreedesc
     *
     * @return void
     */
    public function testOcifreedesc()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 67, 'Function ocifreedesc() is deprecated since PHP 5.4; Use OCI-Lob::free() instead');
    }

    /**
     * Test ocifreestatement
     *
     * @return void
     */
    public function testOcifreestatement()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 68, 'Function ocifreestatement() is deprecated since PHP 5.4; Use oci_free_statement() instead');
    }

    /**
     * Test ociinternaldebug
     *
     * @return void
     */
    public function testOciinternaldebug()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 69, 'Function ociinternaldebug() is deprecated since PHP 5.4; Use oci_internal_debug() instead');
    }

    /**
     * Test ociloadlob
     *
     * @return void
     */
    public function testOciloadlob()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 70, 'Function ociloadlob() is deprecated since PHP 5.4; Use OCI-Lob::load() instead');
    }

    /**
     * Test ocilogoff
     *
     * @return void
     */
    public function testOcilogoff()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 71, 'Function ocilogoff() is deprecated since PHP 5.4; Use oci_close() instead');
    }

    /**
     * Test ocilogon
     *
     * @return void
     */
    public function testOcilogon()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 72, 'Function ocilogon() is deprecated since PHP 5.4; Use oci_connect() instead');
    }

    /**
     * Test ocinewcollection
     *
     * @return void
     */
    public function testOcinewcollection()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 73, 'Function ocinewcollection() is deprecated since PHP 5.4; Use oci_new_collection() instead');
    }

    /**
     * Test ocinewcursor
     *
     * @return void
     */
    public function testOcinewcursor()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 74, 'Function ocinewcursor() is deprecated since PHP 5.4; Use oci_new_cursor() instead');
    }

    /**
     * Test ocinewdescriptor
     *
     * @return void
     */
    public function testOcinewdescriptor()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 75, 'Function ocinewdescriptor() is deprecated since PHP 5.4; Use oci_new_descriptor() instead');
    }

    /**
     * Test ocinlogon
     *
     * @return void
     */
    public function testOcinlogon()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 76, 'Function ocinlogon() is deprecated since PHP 5.4; Use oci_new_connect() instead');
    }

    /**
     * Test ocinumcols
     *
     * @return void
     */
    public function testOcinumcols()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 77, 'Function ocinumcols() is deprecated since PHP 5.4; Use oci_num_fields() instead');
    }

    /**
     * Test ociparse
     *
     * @return void
     */
    public function testOciparse()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 78, 'Function ociparse() is deprecated since PHP 5.4; Use oci_parse() instead');
    }

    /**
     * Test ociplogon
     *
     * @return void
     */
    public function testOciplogon()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 79, 'Function ociplogon() is deprecated since PHP 5.4; Use oci_pconnect() instead');
    }

    /**
     * Test ociresult
     *
     * @return void
     */
    public function testOciresult()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 80, 'Function ociresult() is deprecated since PHP 5.4; Use oci_result() instead');
    }

    /**
     * Test ocirollback
     *
     * @return void
     */
    public function testOcirollback()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 81, 'Function ocirollback() is deprecated since PHP 5.4; Use oci_rollback() instead');
    }

    /**
     * Test ocirowcount
     *
     * @return void
     */
    public function testOcirowcount()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 82, 'Function ocirowcount() is deprecated since PHP 5.4; Use oci_num_rows() instead');
    }

    /**
     * Test ocisavelob
     *
     * @return void
     */
    public function testOcisavelob()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 83, 'Function ocisavelob() is deprecated since PHP 5.4; Use OCI-Lob::save() instead');
    }

    /**
     * Test ocisavelobfile
     *
     * @return void
     */
    public function testOcisavelobfile()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 84, 'Function ocisavelobfile() is deprecated since PHP 5.4; Use OCI-Lob::import() instead');
    }

    /**
     * Test ociserverversion
     *
     * @return void
     */
    public function testOciserverversion()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 85, 'Function ociserverversion() is deprecated since PHP 5.4; Use oci_server_version() instead');
    }

    /**
     * Test ocisetprefetch
     *
     * @return void
     */
    public function testOcisetprefetch()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 86, 'Function ocisetprefetch() is deprecated since PHP 5.4; Use oci_set_prefetch() instead');
    }

    /**
     * Test ocistatementtype
     *
     * @return void
     */
    public function testOcistatementtype()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 87, 'Function ocistatementtype() is deprecated since PHP 5.4; Use oci_statement_type() instead');
    }

    /**
     * Test ociwritelobtofile
     *
     * @return void
     */
    public function testOciwritelobtofile()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 88, 'Function ociwritelobtofile() is deprecated since PHP 5.4; Use OCI-Lob::export() instead');
    }

    /**
     * Test ociwritetemporarylob
     *
     * @return void
     */
    public function testOciwritetemporarylob()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php');

        $this->assertWarning($file, 89, 'Function ociwritetemporarylob() is deprecated since PHP 5.4; Use OCI-Lob::writeTemporary() instead');
    }

    /**
     * Test when setting the testVersion
     *
     * @return void
     */
    public function testSettingTestVersion()
    {
        $file = $this->sniffFile('sniff-examples/deprecated_functions.php', '5.2');
        $this->assertNoViolation($file, 19);

        $file = $this->sniffFile('sniff-examples/deprecated_functions.php', '5.3');
        $this->assertWarning($file, 19, 'Function mysqli_fetch() is deprecated since PHP 5.3; Use mysqli_stmt::fetch() instead');
    }
}