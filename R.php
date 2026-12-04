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
 *                     Last Modified: Thursday, February 12, 2026 @ 2214 hrs.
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
 * Edit: RoCEv2 has been added to the
 *       product title. 
 *       5 :: Thursday, October 23, 2025 @ 0155 hrs.
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * Edit: Added sysops application dir. 
 *       5 :: Thursday, October 23, 2025 @ 0258 hrs.
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * Edit: Commented out the lightbox_helper
 *       application directory. 
 *       5 :: Thursday, October 23, 2025 @ 0259 hrs.
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * Edit: Commented out the _crnrstn 
 *       framework directory in favor of using 
 *       the global function input parameter 
 *       defaults for _crnrstn_registry_resource_filepath_return(). 
 *       5 :: Sunday, October 26, 2025 @ 2340 hrs.
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * Edit: Renamed the following class 
 *       object variables and input 
 *       parameters in the CLR-SSL 
 *       framework: 
 *
 *       - $oCRNRSTN changed to $R. 
 *
 *       - $framework_directory changed 
 *         to $R_framework_directory. 
 *
 *       - $resource_name changed 
 *         to $R_resource_name. 
 *
 *       - $hmac_algorithm_override and 
 *         $oCRNRSTN_config_salt_override 
 *         changed to 
 *         $R_hmac_algorithm_override. 
 *
 *       - crnrstn __construct() input param 
 *         $CRNRSTN_debug_mode_override changed 
 *         to $R_debug_mode_override. 
 *
 *       - crnrstn __construct() input param 
 *         $CRNRSTN_log_silo_profile_override 
 *         removed. 
 *
 *
 *       5 :: Sunday, March 29, 2026 @ 2142 hrs.
 *       Last Modified: Sunday, May 17, 2026 @ 1047 hrs.
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * Edit: Added System Test to the 
 *       CLR-SSL debug profile and 
 *       set it to 3. 
 *       5 :: Monday, July 6, 2026 @ 0601 hrs.
 *
 */

/* # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * CLR-SSL Framework                   Last Modified: 
 * Installation                        December 3, 2026 
 *                                     @ 0148 hrs.
 *
 * Index 
 * ----------------------------------------------------
 * Section     Title 
 * ----------------------------------------------------
 * R_doc0000   User-configurable settings 
 * R_doc0001   Setting the debug mode 
 * R_doc0002   Setting the resource name 
 * R_doc0003   Installation on Ubuntu® OS 
 * R_doc0004   Installation on Windows® OS 
 * R_doc0005   Using an application folder 
 * R_doc0006   Advanced installation to a non-web 
 *             accessible system or network location. 
 * R_doc0007   Configuring administrative access. 
 * R_doc0008   Configuring the MySQL/Maria database. 
 * R_doc0009   Logging into the CLR-SSL. 
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * R_doc0000                          User-Configurable
 *                                     CLR-SSL Settings
 *
-----------------------------------------------------*/
$R_debug_mode_override = 0;
$R_resource_name       = 'crnrstn';
$application_directory = '';
$R_framework_directory = '_R';

/* ----------------------------------------------------
 * End of Section R_doc0000           User-Configurable
 *                                     CLR-SSL Settings
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * R_doc0001                     Setting the Debug Mode
 *
 *
 * In this section, we will look at how to set the 
 * CLR-SSL debug mode variable, $R_debug_mode_override.
 *
 *
 * In general, CLR-SSL debugging should be off unless 
 * there is a problem that is actively being 
 * investigated. In general, the debugging mode should 
 * be managed through the framework's admin dashboard 
 * by signing in to the CLR-SSL IM (instant messenger) 
 * client and editing the web site profile as admin. 
 *
 *
 * Access to logs and system alerts: 
 * ----------------------------------------------------
 * Using a browser to sign-in to the CLR-SSL IM client 
 * as admin will provide access to UI prompts with any 
 * available informational alerts, system activity log 
 * dashboard pages, and email notifications depending 
 * on the admin's preference profile settings for 
 * notifications and alerts. For documentation on 
 * signing into the CLR-SSL IM client, please see 
 * section R_doc0009 "Logging into the CLR-SSL". 
 *
 *
 * To affect the CLR-SSL framework debug mode without 
 * logging in to the browser IM client, please see 
 * $R_debug_mode_override in section R_doc0000 above, 
 * or continue for more documentation on setting the 
 * CLR-SSL debug mode. 
 *
 * The CLR-SSL debug options are as follows: 
 *
 * Title         Input Value       Description
 * ----------------------------------------------------
 * OFF...........(int) 0...........No debugging enabled
 * ON............(int) 1...........Debugging is enabled
 * SYSTEM LOG....(int) 2...........Debug to system logs
 * SYSTEM TEST...(int) 3...........Debug to system test
 *
 *
 * Changing the debug mode through the admin dashboard:
 * ----------------------------------------------------
 * Debug mode settings can be managed at both a 
 * directory and file level by signing into the 
 * IM client as admin and accessing framework settings 
 * through the admin dashboard. 
 *
 *
 * Note: 
 *    The debug mode, $R_debug_mode_override, can be 
 *    set in section R_doc0000, above, without logging 
 *    into the IM client. 
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * R_doc0002                      Setting Resource Name
 *
 *
 * In this section, we will look at how to set the 
 * CLR-SSL resource name variable, $R_resource_name.
 *
 *
 * The CLR-SSL framework provides access to three (3) 
 * different framework profiles or products, and 
 * each product has a distinct initialization 
 * (or boot-up) profile with optimized resource 
 * requirements for the primary use case of the 
 * IM enabled product. 
 *
 *
 * To set the framework resource name without logging 
 * in to the CLR-SSL IM client, please see 
 * $R_resource_name in section R_doc0000 above, or 
 * continue for more documentation on setting the 
 * CLR-SSL boot-up resource name. For documentation on 
 * signing into the CLR-SSL IM client, please see 
 * section R_doc0009 "Logging into the CLR-SSL". 
 *
 *
 * The available CLR-SSL resource names are as follows: 
 *
 * String Input Value          IM Enabled Product Title
 * ----------------------------------------------------
 * crnrstn...................................CRNRSTN ::
 * crnrstn_registry_user..........CLR-SSL Registry User
 * lightbox_helper_by_eVifweb.......The Lightbox Helper
 *                                          by eVifweb®
 *
 * Configuring Resource Name: Three (3) Examples
 * ----------------------------------------------------
 * 1) $R_resource_name = 'crnrstn';
 * 2) $R_resource_name = 'crnrstn_registry_user';
 * 3) $R_resource_name = 'lightbox_helper_by_eVifweb';
 *
 *
 * Changing the framework resource name through the 
 * admin dashboard: 
 * ----------------------------------------------------
 * The CLR-SSL framework resource name settings can be 
 * managed at both a directory and file level by 
 * signing into the IM client as admin and accessing 
 * framework settings through the admin dashboard. 
 * For documentation on signing into the CLR-SSL IM 
 * client, please see section R_doc0009 "Logging into 
 * the CLR-SSL". 
 *
 *
 * Note: 
 *    The resource name, $R_resource_name, can be set 
 *    in section R_doc0000, above, without logging into
 *    the IM client. 
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * R_doc0003                 Installation on Ubuntu® OS
 *
 *
 * In this section, we will look at how to initialize 
 * the CLR-SSL application and framework directory 
 * variables for an installation on Ubuntu® 
 *
 *
 * Here are instructions for installing the CLR-SSL 
 * into an Ubuntu® or Linux-like file system. 
 *
 *
 * Setting directory variables for a CLR-SSL 
 * installation on Ubuntu® 
 * ----------------------------------------------------
 * PHP Variable Name                  Directory Purpose
 * ----------------------------------------------------
 * $application_directory    CLR-SSL application folder
 * $R_framework_directory      CLR-SSL framework folder
 *
 *
 *                              CLR-SSL installation on 
 * File *Path Locations          Ubuntu® 18.04.1 LTS VM
 * ----------------------------------------------------
 * /var/www/html/_R
 * http://172.16.225.128/_R
 * http://172.16.225.128/R.php
 *
 * [*] Please note that in this example, the default 
 *     CLR-SSL framework folder name, '_R', is used. 
 *
 *
 *                              CLR-SSL installation on 
 * Ubuntu® Path Anatomy          Ubuntu® 18.04.1 LTS VM
 * ----------------------------------------------------
 * Given:         /var/www/html/_R
 * File Path:     /var/www/html/ [/]                       _R                    /class/crnrstn/crnrstn.class.php
 * Path Anatomy:  /var/www/html/ [no application folder] / [framework directory] /class/crnrstn/crnrstn.class.php
 *
 *
 *                              CLR-SSL installation on 
 * Ubuntu® Path Map              Ubuntu® 18.04.1 LTS VM
 * ----------------------------------------------------
 * /var/www/html/ [$application_directory='']  \  [$R_framework_directory='_R'] /class/crnrstn/crnrstn.class.php
 *
 *
 * Initializing Ubuntu® 
 * Application and              CLR-SSL installation on 
 * Framework Directories         Ubuntu® 18.04.1 LTS VM
 * ----------------------------------------------------
 * $application_directory = '';
 * $R_framework_directory = '_R';
 *
 *
 * Note: 
 *    Please note that, unless specified otherwise, 
 *    the default framework directory, '_R', will 
 *    be used in all examples. 
 *
 * Note: 
 *    Please note that, the CLR-SSL application and 
 *    framework directory path settings that are used 
 *    in section R_doc0000 should honor the local 
 *    file system. 
 *
 * Note: 
 *    The application and framework directory path 
 *    information can be set in section 
 *    R_doc0000, above. 
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * R_doc0004                Installation on Windows® OS
 *
 *
 * In this section, we will look at how to initialize 
 * the CLR-SSL application and framework directories 
 * for an installation on Windows® 
 *
 *
 * Here are instructions for installing the CLR-SSL on 
 * top of the Windows® operating system; 
 * a Ginstar Computers® (1046 Northside DR NW, Atlanta, 
 * GA, 30318-5427) purchased copy of Windows® XP® Pro 
 * was used for this example. 
 *
 *
 * Setting directory variables for a CLR-SSL 
 * installation on Windows® 
 * ----------------------------------------------------
 * PHP Variable Name                  Directory Purpose
 * ----------------------------------------------------
 * $application_directory    CLR-SSL application folder
 * $R_framework_directory      CLR-SSL framework folder
 *
 *
 *                                 CLR-SSL installation
 * File *Path Locations          on Windows® XP® Pro VM
 * ----------------------------------------------------
 * C:\xampp\htdocs\_R
 * http://127.0.0.1/_R
 * http://127.0.0.1/R.php
 *
 * [*] Please note that in this example, the default 
 *     CLR-SSL framework folder name, '_R', is used. 
 *
 *
 *                                 CLR-SSL installation
 * Windows® Path Anatomy         on Windows® XP® Pro VM
 * ----------------------------------------------------
 * Given:         C:\xampp\htdocs\_R
 * File Path:     C:\xampp\htdocs\ [\]                       _R                    /class/crnrstn/crnrstn.class.php
 * Path Anatomy:  C:\xampp\htdocs\ [no application folder] / [framework directory] /class/crnrstn/crnrstn.class.php
 *
 *
 *                                 CLR-SSL installation
 * Windows® Path Map             on Windows® XP® Pro VM
 * ----------------------------------------------------
 * C:\xampp\htdocs\ [$application_directory='']  \  [$R_framework_directory='_R'] \class\crnrstn\crnrstn.class.php
 *
 *
 * Initializing Windows® 
 * Application and                 CLR-SSL installation
 * Framework Directories         on Windows® XP® Pro VM
 * ----------------------------------------------------
 * $application_directory = '';
 * $R_framework_directory = '_R';
 *
 *
 * Note: 
 *    Please note that, unless specified otherwise, 
 *    the default framework directory, '_R', will 
 *    be used in all examples. 
 *
 * Note: 
 *    Please note that, the CLR-SSL application and 
 *    framework directory path settings that are used 
 *    in section R_doc0000 should honor the local 
 *    file system. 
 *
 * Note: 
 *    The application and framework directory path 
 *    information can be set in section 
 *    R_doc0000, above. 
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * R_doc0005                Using an application folder
 *
 *
 * In this section, we will look at how to initialize 
 * the CLR-SSL application and framework directories 
 * for a framework installation that is within a 
 * custom application folder. 
 *
 * Here are instructions for setting the application 
 * and framework directories, or for installing the 
 * CLR-SSL into a custom folder that is accessible by 
 * browser in the server's main web directory. 
 *
 *
 * Setting directory variables for a CLR-SSL 
 * installation within a custom application folder 
 * ----------------------------------------------------
 * PHP Variable Name                  Directory Purpose
 * ----------------------------------------------------
 * $application_directory    CLR-SSL application folder
 * $R_framework_directory      CLR-SSL framework folder
 *
 *
 *                            CLR-SSL installation in a
 * File *Path Locations       custom application folder
 * ----------------------------------------------------
 * /var/www/html/php_foo_app_name/_R
 * http://172.16.225.128/php_foo_app_name/_R
 * http://172.16.225.128/php_foo_app_name/R.php
 *
 * [*] Please note that in this example, the default 
 *     CLR-SSL framework folder name, '_R', is used. 
 *
 *
 *                            CLR-SSL installation in a
 * Custom Path Anatomy        custom application folder
 * ----------------------------------------------------
 * Given:         /var/www/html/php_foo_app_name/_R
 * File Path:     /var/www/html/ php_foo_app_name     / _R                    /class/crnrstn/crnrstn.class.php
 * Path Anatomy:  /var/www/html/ [application folder] / [framework directory] /class/crnrstn/crnrstn.class.php
 *
 *
 *                            CLR-SSL installation in a 
 * Custom Path Map            custom application folder
 * ----------------------------------------------------
 * /var/www/html/ [$application_directory='php_foo_app_name']  \  [$R_framework_directory='_R'] /class/crnrstn/crnrstn.class.php
 *
 *
 * Initializing Custom 
 * Application and            CLR-SSL installation in a
 * Framework Directories      custom application folder
 * ----------------------------------------------------
 * $application_directory = 'php_foo_app_name';
 * $R_framework_directory = '_R';
 *
 *
 * Note: 
 *    Please note that, unless specified otherwise, 
 *    the default framework directory, '_R', will 
 *    be used in all examples. 
 *
 * Note: 
 *    Please note that, the CLR-SSL application and 
 *    framework directory path settings that are used 
 *    in section R_doc0000 should honor the local 
 *    file system. 
 *
 * Note: 
 *    The application and framework directory path 
 *    information can be set in section 
 *    R_doc0000, above. 
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * R_doc0006                 Advanced installation to a 
 *                           non-web accessible system 
 *                           or network location. 
 *
 *
 * In this section, we will look at how to initialize 
 * the CLR-SSL application and framework directories 
 * for a framework installation that is within a non-
 * web accessible system or network location.
 *
 * TODO :: Remove this TODO when asset mapping is back 
 *         online, the CLR-SSL will load images, JS 
 *         and CSS as expected, and installation to a 
 *         non-web accessible system or network 
 *         location can be tested successfully. 
 *         5 :: Wednesday, December 2, 2026 @ 2222 hrs.
 *
 * Here are instructions for installing the 
 * CLR-SSL into a custom folder that is within a non-
 * web accessible system or network location.
 *
 *
 * Setting directory variables for a CLR-SSL 
 * installation within a non-web accessible custom 
 * application folder 
 * ----------------------------------------------------
 * PHP Variable Name                  Directory Purpose
 * ----------------------------------------------------
 * $application_directory    CLR-SSL application folder
 * $R_framework_directory      CLR-SSL framework folder
 *
 *
 *                            CLR-SSL installation in a
 *                            non-web accessible custom
 * File *Path Locations       application folder
 * ----------------------------------------------------
 * /var/no_html_access_app_resources/_R
 * [There is no HTTP URL to the framework directory.]
 * http://172.16.225.128/R.php
 *
 * [*] Please note that in this example, the default 
 *     CLR-SSL framework folder name, '_R', is used. 
 *
 *
 *                            CLR-SSL installation in a
 *                            non-web accessible custom
 * Custom Path Anatomy        application folder
 * ----------------------------------------------------
 * Given:         /var/no_html_access_app_resources/_R
 * File Path:     /var/ no_html_access_app_resources  / _R                    /class/crnrstn/crnrstn.class.php
 * Path Anatomy:  /var/www/html/ [application folder] / [framework directory] /class/crnrstn/crnrstn.class.php
 *
 *
 *                            CLR-SSL installation in a
 *                            non-web accessible custom
 * Custom Path Map            application folder
 * ----------------------------------------------------
 * /var/www/html/ [$application_directory='../../no_html_access_app_resources']  \  [$R_framework_directory='_R'] /class/crnrstn/crnrstn.class.php
 *
 *
 * Initializing Custom        CLR-SSL installation in a
 * Application and            non-web accessible custom
 * Framework Directories      application folder
 * ----------------------------------------------------
 * $application_directory = '../../no_html_access_app_resources';
 * $R_framework_directory = '_R';
 *
 *
 * Note: 
 *    Please note that, unless specified otherwise, 
 *    the default framework directory, '_R', will 
 *    be used in all examples. 
 *
 * Note: 
 *    Please note that, the CLR-SSL application and 
 *    framework directory path settings that are used 
 *    in section R_doc0000 should honor the local 
 *    file system. 
 *
 * Note: 
 *    The application and framework directory path 
 *    information can be set in section 
 *    R_doc0000, above. 
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * R_doc0007          Configuring administrative access
 *
 *
 * In this section, we will look at how to initialize 
 * the primary admin account for the CLR-SSL framework.
 * An activated administrative account will provide 
 * access to many features and functionality that will 
 * provide assistance in managing the IM application, 
 * the database, and the web server chassis or VM. 
 *
 *
 * To configure an admin account for the CLR-SSL IM 
 * framework, enter the admin email(s) onto the line in 
 * the configuration file which initializes the email 
 * variable, $email. See the following 2 tables on 
 * where to find the admin config file on 
 * Linux and Windows®:
 *
 * Configuring administrative access 
 * on Ubuntu® 18.04.1 LTS VM 
 * ----------------------------------------------------
 * Configuration File Location                  Ubuntu®
 * ----------------------------------------------------
 * /var/www/html/_R/_config/database.secure/crnrstn.db_config.runtime_exe.php
 *
 *
 * Configuring administrative access 
 * on Windows® XP® Pro VM 
 * ----------------------------------------------------
 * Configuration File                  Windows® XP® Pro
 * ----------------------------------------------------
 * C:\xampp\htdocs\_R\_config\database.secure\crnrstn.db_config.runtime_exe.php
 *
 *
 * Set the admin email variable with a valid 
 * email address and save the file:
 * ----------------------------------------------------
 * $email = '';
 *
 *
 * To initialize the CLR-SSL framework admin account:
 * ----------------------------------------------------
 * 1) Add a valid email address to the $email 
 *    variable in the file, 
 *    crnrstn.db_config.runtime_exe.php. 
 * 2) Save the file,
 *    crnrstn.db_config.runtime_exe.php, so that the 
 *    web site will run the updated file. 
 * 3) Open an internet browser, and go to the R.php 
 *    framework file to load the page. 
 * 
 *    When the page loads, open the CLR-SSL IM client 
 *    that will pop up in the bottom corner, and 
 *    follow the instructions to complete the setup. 
 *
 * Acceptable email address data formats:
 * ----------------------------------------------------
 * $email = 'email@address.com';
 * $email = 'Firstname Lastname email@address.com';
 * $email = 'email001@address.com, email002@address.com, email003@address.com';
 * $email = 'Firstname001 Lastname001 email001@address.com, email002@address.com, Firstname003 email003@address.com';
 *
 * TODO :: Remove this TODO when pipe delimited (and 
 *         the "framework defined concatenation char" 
 *         delimiter) data is acceptable for admin 
 *         email along with the currently 
 *         supported comma. 
 *         5 :: Thursday, December 3, 2026 @ 0034 hrs.
 *
 *
 * Some admin-only features of the CLR-SSL IM client: 
 * ----------------------------------------------------
 * 1) Built in tools for managing multiple CLR-SSL IM 
 *    nodes (in general, a node is one instance of a 
 *    web site running this code). 
 * 2) Tools to managing multiple CLR-SSL clusters 
 *    (a cluster is a software defined collection of 
 *    n+1 nodes). 
 * 3) Web site performance metrics. 
 * 4) Application database management tools. 
 * 4) Account management tools. 
 * 5) Support for custom values for PHP config ini 
 *    variables that are to be set at runtime and are 
 *    stored as custom defined profiles that can be 
 *    assigned to directories and/or files by checking
 *    a check-box. 
 * 7) One click web site back up and recovery for all 
 *    of these settings, database, and web site files. 
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * R_doc0008         Configuring a MySQL/Maria database
 *
 *
 * If no database has been configured, the CLR-SSL IM 
 * framework will run the IM client on top of a dumb 
 * proxy (or will run the IM strictly as thin client), 
 * and Shiloh, the enterprise licensing endpoint 
 * will support the user's IM experience. 
 *
 *
 * In this section, we will look at how to initialize 
 * a primary MySQL or MariaDB database for the CLR-SSL 
 * framework. The path for the required file will next 
 * be given for Linux and Windows, and then 
 * some light instruction. 
 *
 *
 * Here is the required file path for configuring 
 * administrative access and database 
 * on Ubuntu® 18.04.1 LTS VM:
 * ----------------------------------------------------
 * /var/www/html/_R/_config/database.secure/crnrstn.db_config.runtime_exe.php
 *
 *
 * Here is the required file path for configuring 
 * administrative access and database 
 * on Windows® XP® Pro VM: 
 * ----------------------------------------------------
 * C:\xampp\htdocs\_R\_config\database.secure\crnrstn.db_config.runtime_exe.php
 *
 *
 * There are two ways to configure a MySQL 
 * or MariaDB database for the CLR-SSL IM framework: 
 * ----------------------------------------------------
 * Method 1: Initialize a primary database for the 
 *           CLR-SSL framework 
 * ----------------------------------------------------
 * 1) Add a valid email address to the $email 
 *    variable in the file, 
 *    crnrstn.db_config.runtime_exe.php. See section 
 *    R_doc0007 on "Configuring administrative access"
 *    for documentation on setting up an admin email. 
 *
 * 2) Save the file,
 *    crnrstn.db_config.runtime_exe.php, so that the 
 *    web site will run the updated file. 
 *
 * 3) Open an internet browser, and go to the R.php 
 *    framework file to load the page. 
 *
 * 4) When the page loads, open the CLR-SSL IM client 
 *    that will pop up in the bottom corner, and 
 *    follow the instructions to complete the setup. 
 *
 * 5) Please note, if the CLR-SSL IM does not have 
 *    adequate permissions to write to the directory, 
 *    /_R/_config/database.secure, an error will be 
 *    thrown, and the database configuration file, 
 *    crnrstn.db_config.runtime_exe.php, will need to 
 *    be manually updated via copy and paste as the 
 *    web browser instructions will indicate. 
 *
 * ----------------------------------------------------
 * Method 2: Initialize a primary database for the 
 *           CLR-SSL framework
 * ----------------------------------------------------
 * 1) Add a valid email address to the $email 
 *    variable in the file, 
 *    crnrstn.db_config.runtime_exe.php. See section 
 *    R_doc0007 on "Configuring administrative access"
 *    for documentation on setting up an admin email. 
 *
 * 2) While still in the file at step 1 from entering 
 *    a valid email, also complete the input for the 
 *    required database variables for the database 
 *    connectivity profile in your hosting environment:
 *     - $hostname     = 'localhost';
 *     - $username     = '';
 *     - $password     = '';
 *     - $database     = '';
 *     - $port         = '';
 *     - $socket       = '';
 *     - $table_prefix = 'R_';
 *
 * 3) Save the file,
 *    crnrstn.db_config.runtime_exe.php, so that the 
 *    web site will run the updated file. 
 *
 * 4) Open an internet browser, and go to the R.php 
 *    framework file to load the page. 
 *
 * 5) When the page loads, open the CLR-SSL IM client 
 *    that will pop up in the bottom corner, and 
 *    follow the instructions to complete the setup. 
 *
 * # C # R # N # R # S # T # N # :: # L # I # G # H # T
 * R_doc0009                    Logging into the CLR-SSL
 *
 *
 * In this section, we will look at how to sign into 
 * the CLR-SSL IM. 
 *
 *
 * 1) First, open an internet browser, and browse to 
 *    the R.php framework file to load the page. 
 *
 *
 * 2) When the page loads, open the CLR-SSL IM client 
 *    that will pop up in the bottom corner, and 
 *    follow the instructions to log into the 
 *    instant messenger client. 
 *
 *
 * 5 :: Thursday, August 29, 2024 @ 0106 hrs.
 *
 */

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
 * File path assembly 
 * variable initialization. 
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
        $R_exe_filepath = \str_replace(
                             $R_os_path_dir_separator_char . 
                             $R_os_path_dir_separator_char, 
                             $R_os_path_dir_separator_char, 
                             $R_exe_filepath);

    if(!\is_file($R_exe_filepath)){

        $tod              = \gettimeofday();
        $sec              = $tod['sec'];
        $usec             = $tod['usec'];
        $micro_ts         = \strftime('%Y-%m-%d %H:%M:%S', $sec) . 
                            '.' . 
                            \sprintf('%06d', $usec);
        $micro_time_float = $sec . '.' . \sprintf('%06d', $usec);
        $delta_time       = (float) $micro_time_float - $_SERVER['REQUEST_TIME_FLOAT'];
        $R_message_html   = 'R :: [' . $micro_ts . 
                            '] [file ' . 
                            \basename(__FILE__) . '] [lnum ' . 
                            __LINE__ . '] [rtime ' . 
                            \substr($delta_time, 0, -8) . 
                            ' secs] File not found: ' . 
                            $R_exe_filepath;
        $response_code    = 404;
        $version_crnrstn  = '2.00.0001';
        $http_status      = 'Not Found';

        if(\strlen($R_message_html) > 0) 
            $R_message_html = '<br><br>
                              <span style="font-weight:normal;">' .
                              $R_message_html . '</span>';

        // Prepare a response header profile. 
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
        'sans-serif; background-color:#BEBEBE; ' . 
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
        # C # R # N # R # S # T # N # :: # L # I # G # H # T
        ASCII Artwork Generated by CRNRSTN :: v' . 
        $version_crnrstn . '
        Artwork Title :: Isometric3
        Timestamp :: ' . 
        $micro_ts . '

        Creative Source :: http://patorjk.com/software/taag/#p=display&f=Isometric3&t=CRNRSTN%20%3A%3A
        Date :: Sunday, Jul 31, 2022 @ 0949 hrs. 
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
 *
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

?><!DOCTYPE html>
<html lang="<?php echo $R->iso_language_html(); ?>">
    <head>
        <title><?php
            echo $R->get_crnrstn('CLR_SSL_long_TEXT'); ?> v<?php
            echo $R->version_crnrstn();
            ?>. <?php
            echo $R->get_crnrstn('CLR_SSL_short_TEXT'); ?>.</title>
        <link rel="shortcut icon" type="image/x-icon" href="<?php echo $R_directory_shift . 
        $R_framework_directory; 
        ?>/ui/imgs/favicon/system/crnrstn/favicon.ico?<?php
        echo $session_salt; ?>=favicon&R_cache='<?php
        echo $R->file_url_cache_id($R->get_crnrstn('R_framework_path') .
                 '/ui/imgs/favicon/system/crnrstn/favicon.ico'); ?>" />
        <link type="text/css" rel="stylesheet" href="<?php echo $R_directory_shift . 
        $R_framework_directory; 
        ?>/ui/css/crnrstn.main_desktop.css?<?php
        echo $session_salt; ?>=main_desktop.css&R_cache='<?php
        echo $R->file_url_cache_id($R->get_crnrstn('R_framework_path') .
                 '/ui/css/crnrstn.main_desktop.css'); ?>" />
    </head>
    <body>
        <img src="<?php echo $R_directory_shift . 
        $R_framework_directory; 
        ?>/ui/imgs/png/system/crnrstn_logo_lg.png?<?php
        echo $session_salt; ?>=crnrstn_logo_lg&R_cache=<?php
        echo $R->file_url_cache_id($R->get_crnrstn('R_framework_path') .
                 '/ui/imgs/png/system/crnrstn_logo_lg.png');
        ?>"
        width="117" height="70" alt="<?php
        echo $R->get_crnrstn('CLR_SSL_long_TEXT'); ?> v<?php
        echo $R->version_crnrstn();
        ?>. The CLR-SSL." title="<?php
        echo $R->get_crnrstn('CLR_SSL_long_TEXT'); ?> v<?php
        echo $R->version_crnrstn();
        ?>. The CLR-SSL." style="padding:20px;">

        <?php echo $R->ui_module_out('R_lightsaber_2022-2025_copy'); ?>

        <?php echo $R->ui_module_out('R_dom_iframe_proxy'); ?>

        <?php echo $R->get_crnrstn('R_seo_analytics'); ?>

    </body>
</html>