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
|        $Author: OxigenO2 $
+---------------------------------------------------------------+
*/

//define("LWLAN_1", "Field(s) left blank.");
//define("LWLAN_2", "Link word saved.");
//define("LWLAN_3", "Link word updated.");

return [
    'LWLAN_4' => "Žádné spojení slova dosud nebyly definovány.",
    'LWLAN_5' => "Slova",
    'LWLAN_6' => "Odkaz",
    'LWLAN_7' => "Aktivní?",
    'LWLAN_21' => "Slovo automaticky (nebo čárkami oddělený seznam slov)",
    'LWLAN_26' => "Oblasti, v nichž jsou povoleny slovní odkazy",
    'LWLAN_28' => "Stránky, na kterém chcete zakázat slovní odkazy",
    'LWLAN_33' => "Název oblasti",
    'LWLAN_34' => "Souhrny položek",
    'LWLAN_35' => "Základní text",
    'LWLAN_36' => "Popisy (odkazy atd)",
    'LWLAN_40' => "Uživatelem zadané tituly (např. Fórum)",
    'LWLAN_41' => "Uživatelem zadaný základní text (např. Fórum)",
    'LWLAN_50' => "Popis tlačítka",
    'LWLAN_52' => "Slovní odkaz pouze",
    'LWLAN_53' => "Popis tlačítka pouze",
    'LWLAN_54' => "Slovní odkaz a popis",
    'LWLAN_55' => "Otevřít odkaz v novém okně",
    'LWLAN_58' => "Hook předvoleb převeden do formátu 0.8",
    'LWLAN_59' => "Povolení funkcí Ajax",
    'LWLAN_64' => "Potlačit odkaz na aktuální stránce",
    'LWLAN_66' => "Vlastní CSS  třída",
    'LWLAN_67' => "Max. odkazy/tipy",
  //  'LAN_LW_HELP_01' => "Many areas of text have an associated 'context', and linkwords will only be displayed in areas matching that context.",
  //  'LAN_LW_HELP_02' => "The tooltips can use Ajax to get information for display. This usually requires some custom coding.",
    'LAN_LW_HELP_03' => "Obvykle je zbytečné, aby uživatel mohl kliknout na odkaz, pokud je již na stránce, na kterou odkazuje. Pokud je tato možnost vypnuta, v tomto případě se nespustí slovní odkazy.",
    'LAN_LW_HELP_04' => "Slovní odkazy mohou být zakázána na konkrétních stránkách nebo na stránkách odpovídajících vzoru. Sem zadejte tyto (stejná syntaxe jako pro viditelnost v nabídce), jeden vzor na řádek. Pokud vzor končí „!“, Odpovídá to „konci dotazu“ a obvykle jde o přesnou shodu. Jinak se bude shodovat jakákoli adresa URL obsahující zadaný řetězec.",
    'LAN_LW_HELP_05' => "Přidá tuto třídu ke všem vygenerovaným odkazům.",
    'LAN_LW_HELP_10' => "Zde můžete definovat slova, která se stanou odkazy, na které lze kliknout, nebo která zobrazují text po přejetí myší.",
    'LAN_LW_HELP_11' => "To je velká a malá písmena. Pro mapování více slov na stejné odkazy a popisy je oddělte čárkami (bez mezer)",
    'LAN_LW_HELP_12' => "Zde definujte odkaz, na který lze kliknout. Pokud jde o externí odkaz, MUSÍ začínat řetězcem  'http(s)://'. Pokud je to odkaz na tomto webu, lze použít normální {e_XXX} konstanty.",
    'LAN_LW_HELP_13' => "Definuje, které možnosti jsou aktivní.",
    'LAN_LW_HELP_14' => "Definuje text, který se zobrazí, když uživatel přejede myší nad slovem.",
    'LAN_LW_HELP_15' => "Maximální počet stejných slovních odkazů. Musí to být kladné číslo. Používá se, když se stejné slovo v textu nachází vícekrát.",
    'LAN_LW_HELP_16' => "Toto definuje volitelné číselné ID, které se použije při zpracování Ajaxu. Musí to být kladné číslo.",
    'LAN_LW_HELP_17' => "Po zapnutí se odkaz otevře na nové kartě / okně prohlížeče",
    'LAN_LW_HELP_01' => "<b>Oblasti, kde zapnout</b><br />

  mnoho oblastí textu má přidružený „kontext“ a slovní odkazy se zobrazí pouze v oblastech, které tomuto kontextu odpovídají.<br /><br />

  <b>Vypnutí slovních odkazů</b><br />

  Slovní odkazy lze vypnout na konkrétních stránkách nebo na stránkách odpovídajících vzoru. Zadejte je zde (stejná syntaxe jako u menu), jeden vzor na řádek. 

  Pokud vzor končí znakem „!“, znamená to „konec dotazu“ a obvykle jde o přesnou shodu. Jinak vyhoví jakákoli URL adresa obsahující zadaný řetězec.<br />

  Slovní odkazy se v administraci <i>nikdy</i> nezobrazují.<br /><br />

  <b>Zapnout funkce Ajax</b><br />

  Popisky mohou pomocí Ajaxu načítat informace k zobrazení. Obvykle to vyžaduje vlastní programování.<br /><br />

  <b>Potlačit odkaz na aktuální stránce</b><br />

  Obvykle nemá smysl, aby uživatel mohl kliknout na odkaz, pokud se již na dané stránce nachází. Zaškrtnutím této volby tuto možnost odstraníte.<br />",
    'LAN_LW_HELP_02' => "Zde definujte slova, která se stanou odkazy nebo po najetí myší zobrazí text<br /><br />
  <b><u>Slovo pro odkaz</u></b><br />

  Nerozlišují se velká a malá písmena. Pokud má více slov vést na stejné odkazy a popisky, oddělte je čárkami (bez mezer)<br /><br />

  <b><u>Odkaz</u></b><br />

  Zde definujte odkaz, na který lze kliknout. Pokud jde o externí odkaz, [i]musí[/i] začínat „http://“. Pokud jde o odkaz v rámci tohoto webu, lze použít běžné konstanty {e_XXX}.<br /><br />

  <b><u>Popisek</u></b><br />

  Určuje text, který se zobrazí, když uživatel přejede myší přes slovo.<br /><br />

  <b><u>LW ID (ID popisku)</u></b><br /><br />

  Určuje volitelné číselné ID pro zpracování pomocí Ajaxu. Pokud je prázdné, použije se číslo záznamu v databázi.<br /><br />

  <b><u>Aktivovat?</u></b><br />

  Určuje, které možnosti jsou aktivní.",
];
