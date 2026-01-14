<?php
/**
 * @ASCOOS-NAME        : Ascoos OS
 * @ASCOOS-VERSION     : 1.0.0
 * @ASCOOS-SUPPORT     : support@ascoos.com
 * @ASCOOS-BUGS        : https://issues.ascoos.com
 * 
 * @CASE-STUDY         : polyglot_cms_orchestration.php
 * @fileNo             : ASCOOS-OS-CASESTUDY-SEC01004
 * 
 * @desc <English> Polyglot CMS orchestration: WordPress, Joomla and Drupal interpreted,
 *                 translated and executed through the Ascoos OS Macro Engine.
 * @desc <Greek>   Πολυγλωσσική ορχήστρωση CMS: WordPress, Joomla και Drupal ερμηνεύονται,
 *                 μεταφράζονται και εκτελούνται μέσω του Macro Engine του Ascoos OS.
 * 
 * @since PHP 8.3.0+
 */
declare(strict_types=1);

global $AOS_LIBS_PATH;

require_once $AOS_LIBS_PATH . '/wordpress/autoload.php';
require_once $AOS_LIBS_PATH . '/joomla/autoload.php';
require_once $AOS_LIBS_PATH . '/drupal/autoload.php';

use ASCOOS\OS\Kernel\CMS\Interpreters\{
    TWordpressInterpreterHandler,
    TWordpressHookTranslatorHandler,
    TWordpressApiBridgeHandler,
    TWordpressTemplateAdapterHandler,

    TJoomlaInterpreterHandler,
    TJoomlaHookTranslatorHandler,
    TJoomlaApiBridgeHandler,
    TJoomlaTemplateAdapterHandler,

    TDrupalInterpreterHandler,
    TDrupalHookTranslatorHandler,
    TDrupalApiBridgeHandler,
    TDrupalTemplateAdapterHandler
};

use ASCOOS\OS\Kernel\Arrays\Macros\TMacroHandler;
use ASCOOS\OS\Kernel\Arrays\Events\TEventHandler;

try {
    // ------------------------------------------------------------
    // 1. <English> Initialize Macro & Event Engines
    //    <Greek> Αρχικοποίηση Μηχανών Μακροεντολών και Συμβάντων
    // ------------------------------------------------------------
    $macroEngine = new TMacroHandler();
    $eventEngine = new TEventHandler();

    // ------------------------------------------------------------
    // 2. <English> Initialize CMS Interpreters
    //    <Greek> Αρχικοποίηση Διερμηνέων CMS
    // ------------------------------------------------------------
    $wp = new TWordpressInterpreterHandler(['cms' => ['cmsType' => 'wordpress']]);
    $wpTranslator = new TWordpressHookTranslatorHandler();
    $wpApi = new TWordpressApiBridgeHandler();
    $wpTpl = new TWordpressTemplateAdapterHandler();

    $joomla = new TJoomlaInterpreterHandler(['cms' => ['cmsType' => 'joomla']]);
    $joomlaTranslator = new TJoomlaHookTranslatorHandler();
    $joomlaApi = new TJoomlaApiBridgeHandler();
    $joomlaTpl = new TJoomlaTemplateAdapterHandler();

    $drupal = new TDrupalInterpreterHandler(['cms' => ['cmsType' => 'drupal']]);
    $drupalTranslator = new TDrupalHookTranslatorHandler();
    $drupalApi = new TDrupalApiBridgeHandler();
    $drupalTpl = new TDrupalTemplateAdapterHandler();

    // ------------------------------------------------------------
    // 3. <English> Interprets Hooks from all CMS
    //    <Greek> Ερμηνεύει Hooks από όλα τα CMS
    // ------------------------------------------------------------
    $wpHook = $wp->interpretHooks("add_action('wp_head', 'my_custom_head', 10)");
    $joomlaHook = $joomla->interpretComponents("JComponentHelper::getComponent('com_content')");
    $drupalHook = $drupal->interpretHooks("function mymodule_menu() { return ['path' => 'example']; }");

    // ------------------------------------------------------------
    // 4. <English> Translates Hooks to Macro Containers
    //    <Greek> Μετατρέπει τα Hooks σε Macro Containers
    // ------------------------------------------------------------
    $wpMacro = $wpTranslator->translate($wpHook, ['hook' => 'wp_head']);
    $joomlaMacro = $joomlaTranslator->translate($joomlaHook, ['component' => 'com_content']);
    $drupalMacro = $drupalTranslator->translate($drupalHook, ['hook' => 'menu']);

    // ------------------------------------------------------------
    // 5. <English> Register Conditional Macros
    //    <Greek> Καταχώριση Υποσυνθηκών Μακροεντολών
    // ------------------------------------------------------------
    $macroEngine->addConditionalMacro(
        $wpMacro->condition->condition,
        fn() => $wpMacro->executeIfTrue()
    );

    $macroEngine->addConditionalMacro(
        $joomlaMacro->condition->condition,
        fn() => $joomlaMacro->executeIfTrue()
    );

    $macroEngine->addConditionalMacro(
        $drupalMacro->condition->condition,
        fn() => $drupalMacro->executeIfTrue()
    );

    // ------------------------------------------------------------
    // 6. <English> Unified API Access
    //    <Greek> Ενοποιημένη Πρόσβαση API
    // ------------------------------------------------------------
    $wpPost = $wpApi->bridge('get_post', [42]);
    $joomlaUser = $joomlaApi->bridge('JFactory::getUser', []);
    $drupalNode = $drupalApi->bridge('node_load', [123]);

    // ------------------------------------------------------------
    // 7. <English> Unified Template Adaptation
    //    <Greek> Ενοποιημένη Προσαρμογή Προτύπου
    // ------------------------------------------------------------
    $wpTplCode = '<?php get_header(); ?> <h1><?php the_title(); ?></h1> <?php get_footer(); ?>';
    $joomlaTplCode = '<jdoc:include type="component" />';
    $drupalTplCode = '<?php print $title; ?> <?php print $content; ?>';

    $wpUnified = $wpTpl->adapt($wpTplCode);
    $joomlaUnified = $joomlaTpl->adapt($joomlaTplCode);
    $drupalUnified = $drupalTpl->adapt($drupalTplCode);

    // ------------------------------------------------------------
    // 8. <English> Execute All Conditional Macros
    //    <Greek> Εκτέλεση όλων των υπό όρους μακροεντολών
    // ------------------------------------------------------------
    $results = $macroEngine->runAllConditional();

    // ------------------------------------------------------------
    // 9. <English> Output Summary
    //    <Greek> Περίληψη Αποτελεσμάτων
    // ------------------------------------------------------------
    echo "=== Polyglot CMS Orchestration ===\n\n";

    echo "Macro Results:\n";
    print_r($results);

    echo "\nUnified API Data:\n";
    print_r([
        'WordPress Post' => $wpPost,
        'Joomla User' => $joomlaUser,
        'Drupal Node' => $drupalNode
    ]);

    echo "\nUnified Templates:\n";
    echo "WP: $wpUnified\n";
    echo "Joomla: $joomlaUnified\n";
    echo "Drupal: $drupalUnified\n";

    // ------------------------------------------------------------
    // 10. <English> Resources Release
    //     <Greek> Απελευθέρωση πόρων
    // ------------------------------------------------------------
    $eventEngine->FreeObjects(
        $wp, $wpTranslator, $wpApi, $wpTpl,
        $joomla, $joomlaTranslator, $joomlaApi, $joomlaTpl,
        $drupal, $drupalTranslator, $drupalApi, $drupalTpl,
        $macroEngine, $eventEngine
    );

} catch (Exception $e) {
    echo "Error: {$e->getMessage()}\n";
}
?>