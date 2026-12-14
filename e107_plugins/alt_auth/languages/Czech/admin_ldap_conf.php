<?php
/*
+---------------------------------------------------------------+
|        e107 website content management system Czech Language File
|        Released under the terms and conditions of the
|        GNU General Public License (http://gnu.org).
|        Last Modified: 2026/09/15 12:41:53
|
|        $URL: https://github.com/e107translations/Czech $
|        $Revision: 2.4.0 $
|        $Author: Oxigen $
+---------------------------------------------------------------+
*/

/**
 *	e107 Alternate authorisation plugin
 *
 *	@package	e107_plugins
 *	@subpackage	alt_auth
 *	@version 	$Id$;
 */


return [
    'LDAPLAN_1' => "Adresa serveru",
    'LDAPLAN_2' => "Základní DN nebo doména<br>LDAP - zadejte Dn_databáze<br>AD - zadejte úplný název domény např ad.mydomain.co.uk",
    'LDAPLAN_3' => "Uživatel pro procházení LDAP<br />Úplný kontext uživatele, který může prohledávat adresář.",
    'LDAPLAN_4' => "Heslo pro procházení LDAP<br />Heslo uživatele pro procházení LDAP.",
    'LDAPLAN_5' => "LDAP verze",
    'LDAPLAN_6' => "Nastavit LDAP autentizaci",
    'LDAPLAN_7' => "eDirectory filtr hledání:",
    'LDAPLAN_8' => "To bude použit k zajištění že uživatelské jméno je správné stromě,<br>například '(objectclass=inetOrgPerson)'",
    'LDAPLAN_9' => "Současný filtr pro hledání je:",
    'LDAPLAN_10' => "Nastavení aktualizováno",
    'LDAPLAN_11' => "Upozornění: Zdá se, že modul ldap není v současné době k dispozici; nastavení metody ověřování LDAP pravděpodobně nebude fungovat!",
    'LDAPLAN_12' => "VAROVÁNÍ:  Toto se zobrazí pokud LDAP modul není k dispozici, nastavení vyší metody autentizace na LDAP pravděpodobně nebude fungovat!",
    'LDAPLAN_13' => "Uložit nastavení",
    'LDAPLAN_14' => "OU pro reklamu (např. ou = itdept)",
    'SHOW_COPY_HELP' => true,
    'SHOW_CONVERSION_HELP' => true,
    'LAN_AUTHENTICATE_HELP' => "Tuto metodu lze použít k ověření na většině serverech LDAP, včetně eDirectory je Novell\ a je Microsoft\ Active Directory. To vyžaduje, aby si PHP\ LDAP rozšíření je načten. Naleznete na wiki pro další informace.",
];
