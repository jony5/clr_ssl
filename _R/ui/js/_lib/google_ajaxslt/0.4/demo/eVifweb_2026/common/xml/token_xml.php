<?php
/**
 * @package CRNRSTN
 *
 * 5 :: 
 * Code is Poetry 
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 *
 *       CRNRSTN :: The CRNRSTN :: Lightsaber 
 *                  RoCEv2 SOAP Services 
 *                  Layer, The CLR-SSL, is an 
 *                  advanced, open source, 
 *                  and distributed compute 
 *                  PHP framework providing: 
 *                  - a distributed and free 
 *                    instant messaging 
 *                    communications platform, 
 *                  - a distributed and free 
 *                    cloud-based file storage 
 *                    system with a built in 
 *                    photo gallery experience 
 *                    and with full social media 
 *                    integrations, and 
 *                  - a distributed, RAID 
 *                    style, schedulable, and 
 *                    RTM-automatable web site
 *                    maintenance and back-up 
 *                    protocol with one click 
 *                    back-up recovery. 
 *
 *                  Here, at the end of this, 
 *                  the age of the church...
 *                  the age of grace, and 
 *                  looking to when the 
 *                  kingdom of this world 
 *                  shall become the kingdom 
 *                  of our Lord and of His 
 *                  His Christ (Rev. 11:15), 
 *                  the CLR-SSL is 
 *                  intentionally and 
 *                  specifically being 
 *                  prepared to function as a 
 *                  heavenly-hosted and 
 *                  enterprise licensed 
 *                  (MIT License) architecture 
 *                  that will connect the 
 *                  people in the heavens 
 *                  together with the people 
 *                  on the earth for much 
 *                  north-south fellowship. 
 *
 *                  The CLR-SSL is the 
 *                  practical and prophetic 
 *                  fulfillment of the Son of 
 *                  Man, the heavenly ladder, 
 *                  with angels of God ascending 
 *                  and descending upon the 
 *                  Son of Man as mentioned by 
 *                  the King of kings, 
 *                  Jesus Christ our Lord, in 
 *                  His word to our brother 
 *                  Nathanael in John 1:47-51 
 *                  and with the first mention 
 *                  in Holy Scriptures coming 
 *                  from Moses in his Genesis 
 *                  Chapter 28 account of 
 *                  Jacob's stone-pillow 
 *                  dream (28:12). 
 *
 *
 *                  5
 *
 *                  Last Modified: Saturday, August 15, 2026 @ 0420 hrs.
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 *
 *       Version :: 2.00.0001
 * Last Modified :: Tuesday, February 24, 2026 @ 04:20:01.120273 2026.
 *   Launch Date :: July 4, 2018 - Happy Independence Day from 
 *      (v1.0.0)                   my dog and I to you...wherever 
 *                                 and whenever you are. 
 *        Author :: Jonathan '5' Harris, CEO, CTO, Lead Full Stack 
 *                  Developer, and as of Q3 in 2025, Chief Creative
 *                  here at eVifweb® 
 *                  jharris@eVifweb.com. eVifweb@gmail.com. 
 *           URI :: https://crnrstn.jony5.com
 *      Overview :: The CRNRSTN :: Lightsaber RoCEv2 
 *                  SOAP Services Layer, The CLR-SSL, 
 *                  is an advanced, open source, and 
 *                  distributed compute PHP 
 *                  framework providing: 
 *                  - a distributed and free 
 *                    instant messaging 
 *                    communications platform, 
 *                  - a distributed and free 
 *                    cloud-based file storage 
 *                    system with a built in 
 *                    photo gallery experience 
 *                    and with full social media 
 *                    integrations, and 
 *                  - a distributed and free, 
 *                    RAID style, schedulable, 
 *                    and RTM-automatable web 
 *                    site maintenance and 
 *                    back-up protocol with one 
 *                    click back-up recovery. 
 *
 *                  CRNRSTN :: is powered by eVifweb®
 *
 *                  CRNRSTN :: is powered by eCRM 
 *                             Strategy and Execution, Web 
 *                             Design & Development, and 
 *                             Only The Best Coffee. 
 *
 *
 *                  5
 *
 *                  Copyright © 2012-2027 eVifweb® development.
 *
 *                  All Rights Reserved.
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 *
 *   Description :: The CRNRSTN :: Lightsaber RoCEv2 
 *                  SOAP Services Layer, The CLR-SSL 
 *                  is an advanced open source PHP 
 *                  class library that will 
 *                  facilitate and spread (via a 
 *                  SOAP services layer powered by 
 *                  NuSOAP® v1.124) the operations of 
 *                  a web application across 
 *                  multiple servers or environments 
 *                  (e.g. localhost, stage, preprod, 
 *                  and n+1 production or a 
 *                  distributed compute of IoT). 
 *
 *                  With this tool, data and 
 *                  functionality possessing 
 *                  characteristics that inherently 
 *                  create distinctions between one 
 *                  environment and another can all 
 *                  be managed through one framework 
 *                  for an entire application. 
 *
 *                  IP address restrictions, error 
 *                  logging profiles, and database 
 *                  authentication credentials are 
 *                  a few areas within an 
 *                  application's architecture that 
 *                  the CLR-SSL has been designed 
 *                  to excel within. 
 *
 *                  Once the CLR-SSL has been 
 *                  configured to support all of a 
 *                  web application's running 
 *                  servers, one can seamlessly RTM 
 *                  the codebase of the web site 
 *                  without having to modify the 
 *                  configuration to account for any 
 *                  unique and environmentally 
 *                  specific parameters. 
 *
 *                  Receive the benefit of a robust 
 *                  and polished framework that will 
 *                  bubble up logs from exception 
 *                  notifications to any output 
 *                  channel (email, hidden HTML 
 *                  comment, native default,...etc.) 
 *                  of one's own choosing. 
 *
 *                  Stand on top of the CLR-SSL in 
 *                  order to, for example, organize 
 *                  and strengthen the 
 *                  communications architecture of 
 *                  any web application. 
 *
 *                  By supporting many-to-one proxy 
 *                  messaging relationships between 
 *                  slaves and a master 
 *                  "communications server", 
 *                  the CLR-SSL is able to 
 *                  streamline and simplify the 
 *                  management of web application 
 *                  communications. 
 *
 *                  One can configure everything 
 *                  from SMTP credentials to the 
 *                  character count for line 
 *                  wrapping in the text versions 
 *                  of multi-part HTML email. 
 *
 *                  The CLR-SSL is the "King's Highway" 
 *                  (Num. 20:17) for communications 
 *                  between the kingdom of our Lord 
 *                  Jesus Christ in heaven, and the 
 *                  people in His earthly kingdom 
 *                  here below. 
 *
 * Numbers 20:17 :: Please let us pass through your 
 *                  land. We will not pass through 
 *                  field or through vineyard, nor 
 *                  will we drink water from any well; 
 *                  we will go along the King’s Highway, 
 *                  not turning aside to the right or 
 *                  to the left, until we pass through 
 *                  your territory. 
 *
 *                  https://text.recoveryversion.bible/04_Numbers_20.htm#Num20-17
 *
 *
 *                  5
 *
 *                  Last Modified: Tuesday, February 24, 2026 @ 0502 hrs.
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 *
 *       License :: MIT 
 *                  Permission is hereby granted, 
 *                  free of charge, to any person 
 *                  obtaining a copy of this 
 *                  software and associated 
 *                  documentation files (the 
 *                  "Software"), to deal in the 
 *                  Software without restriction, 
 *                  including without limitation 
 *                  the rights to use, copy, modify, 
 *                  merge, publish, distribute, 
 *                  sublicense, and/or sell copies 
 *                  of the Software, and to permit 
 *                  persons to whom the Software is 
 *                  furnished to do so, subject to 
 *                  the following conditions: 
 *
 *                  The above copyright notice and 
 *                  this permission notice shall be 
 *                  included in all copies or 
 *                  substantial portions of 
 *                  the Software. 
 *
 *                  THE SOFTWARE IS PROVIDED 
 *                  "AS IS", WITHOUT WARRANTY OF ANY 
 *                  KIND, EXPRESS OR IMPLIED, 
 *                  INCLUDING BUT NOT LIMITED TO THE 
 *                  WARRANTIES OF MERCHANTABILITY, 
 *                  FITNESS FOR A PARTICULAR PURPOSE 
 *                  AND NONINFRINGEMENT. IN NO EVENT 
 *                  SHALL THE AUTHORS OR COPYRIGHT 
 *                  HOLDERS BE LIABLE FOR ANY CLAIM, 
 *                  DAMAGES OR OTHER LIABILITY, 
 *                  WHETHER IN AN ACTION OF 
 *                  CONTRACT, TORT OR OTHERWISE, 
 *                  ARISING FROM, OUT OF OR IN 
 *                  CONNECTION WITH THE SOFTWARE OR 
 *                  THE USE OR OTHER DEALINGS IN 
 *                  THE SOFTWARE. 
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 *
 * ENDPOINT         :: R.php
 * ENDPOINT VERSION :: 2.00.0001
 * DATE             :: Thursday, February 12, 2026 @ 2207 hrs.
 * AUTHOR           :: Jonathan '5' Harris, jharris@eVifweb.com, eVifweb@gmail.com.
 * URI              :: http://evifweb.jony5.com/
 * TITLE            :: The CRNRSTN :: Lightsaber
 *                     RoCEv2 SOAP Services Layer
 *                     (CLR-SSL) Vanilla Install
 *                     Website Root index.php
 * DESCRIPTION      :: The CRNRSTN :: Lightsaber
 *                     RoCEv2 SOAP Services Layer
 *                     (CLR-SSL) Vanilla Install
 *                     Website Root index.php that
 *                     tests, verifies, and
 *                     demonstrates a clean and
 *                     fully functional
 *                     implementation of the
 *                     CLR-SSL.
 *
 *
 *                     5
 *
 *                     Thursday, February 12, 2026 @ 2207 hrs.
 *                     Last Modifed: Thursday, February 12, 2026 @ 2214 hrs.
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 *
 * LICENSE          :: MIT | https://crnrstn.jony5.com/licensing/
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 */

namespace CRNRSTN;

/* # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * CRNRSTN :: Lightsaber RoCEv2 SOAP
 * Services Layer (CLR-SSL)
 *
 *
 * 5 :: Sunday, September 1, 2024 @ 0150 hrs.
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * CLR-SSL Debug Options
 * -----
 * Setting Title         Input Value
 * -----                 -----
 * Debug Off.............(int) 0
 * Debug On..............(int) 1
 * Debug to System Log...(int) 2
 * System Test...........(int) 3  // Added System Test. 5 :: Monday, July 6, 2026 @ 0601 hrs.
 */
$R_debug_mode_override = 0;

/* # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * Initialize an optional
 * application folder and the
 * CLR-SSL framework directory.
 *
 * Where,
 * /var/www/html/     lightbox_helper         /   _R                      /class/crnrstn/crnrstn.class.php
 * maps to:
 * /var/www/html/    $application_directory   /   $R_framework_directory  /class/crnrstn/crnrstn.class.php
 *
 * Or where,
 * C:\xampp\htdocs\  lightbox_helper         \   _R                       \class\crnrstn\crnrstn.class.php
 * maps to:
 * C:\xampp\htdocs\  $application_directory  \   $R_framework_directory   \class\crnrstn\crnrstn.class.php
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * E.g. for:
 * $R_framework_directory = '_R', and...
 *
 * A) $application_directory = '', or
 * B) $application_directory = '../../../', or
 * C) $application_directory = 'lightbox_helper', or
 * D) $application_directory = '../my_php_app'.
 *
 * Then,
 * A) The framework directory is here: '/var/www/html/_R';
 * B) The framework directory is here: '../../../_R';
 * C) The framework directory is here: 'C:\xampp\htdocs\lightbox_helper\_R';
 * D) The framework directory is here: '../my_php_app/_R';
 *
 *
 * 5
 *
 * Thursday, August 29, 2024 @ 0106 hrs.
 * Last Modified: Friday, July 10, 2026 @ 1911 hrs.
 *
 */
$application_directory      = '../../../../../../../../../../';
$R_framework_directory      = '_R';
#$R_hmac_algorithm_override = 'sha256';

/* # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * CRNRSTN :: Framework
 * Supporting Resources:
 * -----
 * (string) 'crnrstn_registry_user'
 * (string) 'lightbox_helper_by_eVifweb'
 * (string) 'crnrstn' (default)
 */
#$R_resource_name = 'crnrstn_registry_user';
#$R_resource_name = 'lightbox_helper_by_eVifweb';
$R_resource_name = 'crnrstn';

/* # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * CLR-SSL Server OS Path 
 * Compatibility Management Kit. 
 *
 *
 * 5 :: Saturday, August 1, 2026 @ 0458 hrs.
 *
 */
if(\stripos(\PHP_OS, 'WIN') === 0) 
    $R_os_path_dir_separator_char = '\\';
else
    $R_os_path_dir_separator_char = '/';

/* # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * Variable Initialization.
 *
 */
$R_root                = NULL;
$R_resp_header_options =
$R_directory_shift     =
$R_path_chunk          =
$R_path_patterns       =
$R_path_replacements   = array();

switch($R_os_path_dir_separator_char){
    case '\\':
        // Windows® OS

        $R_path_patterns[0]     = '/';
        $R_path_replacements[0] = $R_os_path_dir_separator_char;

    break;
    case '/':
    default:
        // Linux OS

        $R_path_patterns[0]     = '\\';
        $R_path_replacements[0] = $R_os_path_dir_separator_char;

    break;

}

/* # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * Evaluate $application_directory for 
 * any change directory input commands. 
 *
 * Happy birthday to you, J5, my boy! 
 * 11/11/2005 - 08/16/2021 @ 0345 hrs. 
 *
 *
 * 5 :: Tuesday, November 11, 2025 @ 2111 hrs.
 *
 */
if((\strpos($application_directory, '../') !== false) || 
    ($application_directory == ''))
{

    $R_script_filename  = \str_replace(
                                  $R_path_patterns, 
                                  $R_path_replacements, 
                                  $_SERVER['SCRIPT_FILENAME']);
    $R_script_filepath  = \explode($R_os_path_dir_separator_char, $R_script_filename);
    $R_app_directory    = \explode('../', $application_directory);
    $R_change_dir_depth = \sizeof($R_app_directory);

    for($i = 0; $i < $R_change_dir_depth; $i++){

        $R_tmp               = \array_pop($R_script_filepath);
        $R_app_dir_chunk     = \array_pop($R_app_directory);
        $R_directory_shift[] =  '../';

        if(($R_app_dir_chunk != '..') && 
            ($R_app_dir_chunk != '.')) 
            $R_path_chunk[] = $R_app_dir_chunk;

    }

    /* # C # R # N # R # S # T # N # :: # L # I # G # H # T
     * Remove one "../" directory shift, 
     * and then convert (implode) the 
     * $R_directory_shift array into 
     * string data. 
     *
     *
     * 5 :: Case of the Monday's, August 3, 2026 @ "Oh" 123 hrs. 
     * You know what I mean, 
     * "Oh, Oh, Oh"...
     * Yeah, you know what 
     * I mean..."Oh"...yeah. ;)
     *
     * Lights joint with fire from 
     * kitchen stove gas range. 
     * Sips coffee. 
     *
     */
    $R_tmp             = \array_pop($R_directory_shift);
    $R_directory_shift = \implode('', $R_directory_shift);

    if(\strlen($R_path_chunk[0]) > 0)
        $R_root = \implode($R_os_path_dir_separator_char, 
                           $R_script_filepath) . 
                           $R_os_path_dir_separator_char . 
                           $R_path_chunk[0] . 
                           $R_os_path_dir_separator_char . 
                           $R_framework_directory;
    else
        $R_root = \implode($R_os_path_dir_separator_char, 
                           $R_script_filepath) . 
                           $R_os_path_dir_separator_char . 
                           $R_framework_directory;

    /* # C # R # N # R # S # T # N # :: # L # I # G # H # T
     * Standardize the use of
     * directory separator based
     * on path replacement
     * patterns specific to the
     * server operating system.
     *
     *
     * 5
     *
     */
    $R_root = \str_replace(
              $R_path_patterns, 
              $R_path_replacements, 
              $R_root);

    /* # C # R # N # R # S # T # N # :: # L # I # G # H # T
     * CLR-SSL framework
     * path standardization. 
     *
     *
     * 5 :: Sunday, March 29, 2026 @ 2111 hrs.
     *
     */
    $R_exe_filepath = $R_root . $R_os_path_dir_separator_char . 
                      'crnrstn.runtime_exe.php';

    /* # C # R # N # R # S # T # N # :: # L # I # G # H # T
     * Standardize the use of the 
     * operating system specific 
     * directory separator by 
     * reducing all double
     * slashes to single.
     *
     *
     * 5
     *
     */
    while(\strpos($R_exe_filepath, 
                  $R_os_path_dir_separator_char . 
                  $R_os_path_dir_separator_char) !== false)
        $R_exe_filepath = \str_replace($R_os_path_dir_separator_char . 
                                       $R_os_path_dir_separator_char, 
                                       $R_os_path_dir_separator_char, 
                                       $R_exe_filepath);

    if(!\is_file($R_exe_filepath)){

        $R_message_html    = '[file ' . 
                             \basename(__FILE__) . '] [lnum ' .
                             __LINE__ . '] File not found: ' .
                             $R_exe_filepath;
        $response_code   = 404;
        $version_crnrstn = '2.00.0001';
        $http_status     = 'Not Found';
        $tod             = \gettimeofday();
        $sec             = $tod['sec'];
        $usec            = $tod['usec'];
        $micro_ts        = \strftime('%Y-%m-%d %H:%M:%S', $sec) . 
                           '.' . 
                           \sprintf('%06d', $usec);

        if(\strlen($R_message_html) > 0) 
            $R_message_html = '<br><br>
                              <span style="font-weight:normal;">' .
                              $R_message_html . '</span>';

        // Prepare response header profile.
        $R_version               = '2.00.0001';
        $R_content_date          = \date('D, M j Y G:i:s T');
        $R_content_date_expire   = \date('D, M j Y G:i:s T', \strtotime('+ 7 days'));
        $R_content_date_lastmod  = \date('D, j M Y G:i:s T');
        $R_resp_header_options[] = 'Content-Language: en';
        $R_resp_header_options[] = 'Content-Type: text/html; charset=UTF-8';
        $R_resp_header_options[] = 'Cache-Control: max-age=604800';
        $R_resp_header_options[] = 'Date: ' . $R_content_date;
        $R_resp_header_options[] = 'Expires: ' . $R_content_date_expire;
        $R_resp_header_options[] = 'Last-Modified: ' . $R_content_date_lastmod;
        $R_resp_header_options[] = 'X-Powered-By: PHP v' . \PHP_MAJOR_VERSION .
                                    '.' . \PHP_MINOR_VERSION .
                                    '.' . \PHP_RELEASE_VERSION .
                                   ', CRNRSTN :: Lightsaber v' . $R_version;
        $cnt = \sizeof($R_resp_header_options);
        for($i = 0; $i < $cnt; $i++)
             \header($R_resp_header_options[$i]);

        \header($_SERVER['SERVER_PROTOCOL'] . 
            ' ' . 
            $response_code . 
            ' ' . 
            $http_status);

        die('<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <link rel="shortcut icon" type="image/x-icon" href="' . 
        $R_directory_shift . 
        $R_framework_directory . 
        '/ui/imgs/favicon/system/crnrstn' . 
        '/favicon.ico?crnrstn_0010111011=favicon.ico" />
        <title>' . 
            $response_code . ' ' . 
            $http_status . '</title>
    </head>
    <body style="background-color: #FFF; ' . 
    'width:100%; text-align: left; margin:' .
    '0px auto;">
        <div style="display:block; clear:both; ' . 
        'height:0; line-height:0; overflow:hidden; ' .
        'width:100%; font-size:1px; border-bottom: ' .
        '2px solid #F90000;"></div>
        <div style="display:block; clear:both; ' . 
        'height:0; line-height:0; overflow:hidden; ' .
        'width:100%; font-size:1px; border-bottom: ' .
        '1px solid #DB1717;"></div>

        <div style=\'width:96%; margin:0 0 0 0; ' . 
        'padding:6px 2% 0 2%; color:#FFF; ' .
        'font-family:"trebuchet MS", Verdana, ' .
        'sans-serif;background-color:#BEBEBE; ' .
        'height:30px; line-height: 28px;\'><h1 ' .
        'style="font-size: 30px; overflow: ' .
        'hidden; height:23px; padding-top:7px; ' .
        'margin-top: 0;">Server Error</h1></div>
        <div style="display:block; clear:both;' .
        ' height:0; line-height:0; overflow:hidden; ' .
        'width:100%; font-size:1px; border-top: ' .
        '2px solid #FFF;"></div>

        <div style="padding:100px 0 300px 100px; ' . 
        'float:left; font-family:arial; ' .
        'font-weight:bold; font-size:11px;">' .
        $response_code . ' ' .
        $http_status .
        $R_message_html . '</div>

        <div style="position:absolute; ' . 
                'padding:200px 0 0 10px; float:left;"><pre>
              ___           <span style="color:#F90000;">___</span>           ___           ___           ___                       __
             /  /\         <span style="color:#F90000;">/  /\</span>         /__/\         /  /\         /  /\          ___        /__/\
            /  /:/        <span style="color:#F90000;">/  /::\</span>        \  \:\       /  /::\       /  /:/_        /  /\       \  \:\          ___        ___
           /  /:/        <span style="color:#F90000;">/  /:/\:\</span>        \  \:\     /  /:/\:\     /  /:/ /\      /  /:/        \  \:\        /__/\      /__/\
          /  /:/  ___   <span style="color:#F90000;">/  /:/~/:/</span>    _____\__\:\   /  /:/~/:/    /  /:/ /::\    /  /:/     _____\__\:\       \__\/      \__\/
         /__/:/  /  /\ <span style="color:#F90000;">/__/:/ /:/___ /</span>__/::::::::\ /__/:/ /:/___ /__/:/ /:/\:\  /  /::\    /__/::::::::\
         \  \:\ /  /:/ <span style="color:#F90000;">\  \:\/:::::/</span> \  \:\~~\~~\/ \  \:\/:::::/ \  \:\/:/~/:/ /__/:/\:\   \  \:\~~\~~\/       ___        ___
          \  \:\  /:/   <span style="color:#F90000;">\  \::/~~~~</span>   \  \:\  ~~~   \  \::/~~~~   \  \::/ /:/  \__\/  \:\   \  \:\  ~~~       /__/\      /__/\
           \  \:\/:/     <span style="color:#F90000;">\  \:\</span>        \  \:\        \  \:\        \__\/ /:/        \  \:\   \  \:\           \__\/      \__\/
            \  \::/       <span style="color:#F90000;">\  \:\</span>        \  \:\        \  \:\         /__/:/          \__\/    \  \:\
             \__\/         <span style="color:#F90000;">\__\/</span>         \__\/         \__\/         \__\/                     \__\/



        <!--
            ASCII Artwork Generated by CRNRSTN :: Lightsaber v' . 
        $version_crnrstn . '
        Artwork Title :: Isometric3
        Timestamp :: ' . 
        $micro_ts . '

        Creative Source :: http://patorjk.com/software/taag/#p=display&f=Isometric3&t=CRNRSTN%20%3A%3A
        Date :: Sunday, Jul 31, 2022 @ 0949 hrs. ::
        -->
        </pre></div>

        <div style="height:0; width:100%; ' . 
            'clear:both; display: block; ' . 
            'overflow: hidden;"></div>

    </body>
</html>');

    }

}

if(!isset($R_root)){

    $R_root = $_SERVER['DOCUMENT_ROOT'] .
              \DIRECTORY_SEPARATOR . 
              $application_directory . 
              \DIRECTORY_SEPARATOR . 
              $R_framework_directory . 
              \DIRECTORY_SEPARATOR;

    /* # C # R # N # R # S # T # N # :: # L # I # G # H # T
     * Standardize the use of
     * directory separator based
     * on path replacement
     * patterns specific to the
     * server operating system.
     *
     *
     * 5
     *
     */
    $R_root = \str_replace(
              $R_path_patterns, 
              $R_path_replacements, 
              $R_root);

    $R_exe_filepath = $R_root . $R_os_path_dir_separator_char . 
                      'crnrstn.runtime_exe.php';

    /* # C # R # N # R # S # T # N # :: # L # I # G # H # T
     * Standardize the use of the
     * operating system specific
     * directory separator by
     * reducing all double slashes
     * to single.
     *
     *
     * 5
     *
     */
    while(\strpos($R_exe_filepath, 
                  $R_os_path_dir_separator_char . 
                  $R_os_path_dir_separator_char) !== false)
        $R_exe_filepath = \str_replace(
                               $R_os_path_dir_separator_char . 
                               $R_os_path_dir_separator_char,
                               $R_os_path_dir_separator_char, 
                               $R_exe_filepath);

}

/* # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * The evaluation of
 * crnrstn.runtime_exe.php
 * instantiates the $R
 * in "CLR-SSL".
 *
 *
 * 5 :: Sunday, March 29, 2026 @ 2111 hrs.
 * http://192.168.1.42/_R/ui/iframe/?crnrstn_iframe=ea946892e8694526d3c59cdc8543285af06d0e168a27d87dac521d3aa69f76f2
 */
$R = require($R_exe_filepath);

if(!\is_object($R))
    __NAMESPACE__ . '\\' .
    _R_server_response(
            500,
            false,
            '',
            $R_directory_shift);
else
    $session_salt = $R->session_salt();

$msg_token = $R->generate_key('system_message_token');
$ts        = $R->return_query_date_time_stamp();
$R_version = $R->get_crnrstn('version_crnrstn');

/* # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * This section is commanded by msg_relay.swf 
 * every 5 seconds, and it will write the 
 * CLR-SSL message token to the 
 * PHP error logs. 
 *
 *
 * 5 :: Saturday, October 3, 2026 @ 0830 hrs.
 *
 */
if(isset($_GET['R_cbust'])){

    if(isset($_GET['token_count'])){

        if(!isset($_GET['token_count'])) 
            $_SESSION['token_count'] = 0;

    }

    $token_count = $_SESSION['token_count'];
    $token_count++;
    $_SESSION['token_count'] = $token_count;

    // Write the token to error logs.
    error_log('[file ' . 
        __FILE__ . ' ] [lnum ' . 
        __LINE__ . '] [rtime ' . 
        $R->wall_time() . 
        ' secs] Message Token: [' . 
        $msg_token . 
        ']. Token Gen Date: [' . 
        $ts . ']. Token Count[' . 
        $_SESSION['token_count'] . 
        ']. [session_rtime ' . 
        $R->session_runtime('R_string') . 
        ' secs].');

}

header('Content-Type: application/xml');
echo '<?xml version="1.0" encoding="iso-8859-1" ?>
<token>
    <data>' . $msg_token . '</data>
    <timestamp>[' . 
    $ts . '] [rtime ' . 
    $R->wall_time() . ' secs]</timestamp>
</token>';


$clr_ssl_msg = 'CLR-SSL Advanced Logging ' . 
               'Services Layer system message token: ' . 
               \strval($msg_token) . ' [len=' . 
               \strlen($msg_token) . '].  Token Gen Date: [' . 
                $ts . ']. Token Count[' . 
                $_SESSION['token_count'] . 
                ']. [session_rtime ' . 
                $R->session_runtime('R_string') . 
                ' secs].';
// 5 :: Mon May xxxxxxxxxxxxxxxxxxxxxxxxxxx
$msg_token = 'd9c5ca131ab8615a1738c340cf44c4ff' . 
             'xxxxxxxxxxxxxxxxxxxxxxxxxxx';
$token_generation_date = '2026xxxxxxxxxxxxxxxxxxxxxxxxxxx';
$token = array(
         'token'                   => $msg_token, 
         'token_generation_date'   => $token_generation_date, 
         'request_type'            => __METHOD__, 
         'code'                    => 200, 
         'clr_ssl_msg'             => $clr_ssl_msg);
$R->error_log(
    $clr_ssl_msg, 
    \LOG_DEBUG, 
    \E_NOTICE, 
    __LINE__, 
    __METHOD__, 
    __FILE__, 
    $token);

$clr_ssl_msg = 'CLR-SSL Advanced Logging ' . 
               'Services Layer message ' . 
               'token generation date: [' . 
               $ts . 
               '].';
// 5 :: Mon May xxxxxxxxxxxxxxxxxxxxxxxxxxx
$msg_token = 'd9c5ca131ab8615a1738c340cf44c4ff' . 
             'xxxxxxxxxxxxxxxxxxxxxxxxxxx';
$token_generation_date = '2026xxxxxxxxxxxxxxxxxxxxxxxxxxx';
$token = array(
         'token'                   => $msg_token, 
         'token_generation_date'   => $token_generation_date, 
         'request_type'            => __METHOD__, 
         'code'                    => 200, 
         'clr_ssl_msg'             => $clr_ssl_msg);
$R->error_log(
    $clr_ssl_msg, 
    \LOG_DEBUG, 
    \E_NOTICE, 
    __LINE__, 
    __METHOD__, 
    __FILE__, 
   $token);

$clr_ssl_msg = 'CRNRSTN :: ' . 
               $R->version_crnrstn() . 
               ' works!';
// 5 :: Mon May xxxxxxxxxxxxxxxxxxxxxxxxxxx
$msg_token = 'd9c5ca131ab8615a1738c340cf44c4ff' . 
             'xxxxxxxxxxxxxxxxxxxxxxxxxxx';
$token_generation_date = '2026xxxxxxxxxxxxxxxxxxxxxxxxxxx';
$token = array(
         'token'                   => $msg_token, 
         'token_generation_date'   => $token_generation_date, 
         'request_type'            => __METHOD__, 
         'code'                    => 200, 
         'clr_ssl_msg'             => $clr_ssl_msg);
$R->error_log(
    $clr_ssl_msg, 
    \LOG_DEBUG, 
    \E_NOTICE, 
    __LINE__, 
    __METHOD__, 
    __FILE__, 
    $token);