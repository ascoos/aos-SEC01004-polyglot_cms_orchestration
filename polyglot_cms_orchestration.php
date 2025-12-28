<?php
/**
 * @ASCOOS-NAME        : Ascoos OS
 * @ASCOOS-VERSION     : 26.0.0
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
    // 1. Initialize Macro & Event Engines
    // ------------------------------------------------------------
    $macroEngine = new TMacroHandler();
    $eventEngine = new TEventHandler();

    // ------------------------------------------------------------
    // 2. Initialize CMS Interpreters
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
    // 3. Interpret Hooks from all CMS
    // ------------------------------------------------------------
    $wpHook = $wp->interpretHooks("add_action('wp_head', 'my_custom_head', 10)");
    $joomlaHook = $joomla->interpretComponents("JComponentHelper::getComponent('com_content')");
    $drupalHook = $drupal->interpretHooks("function mymodule_menu() { return ['path' => 'example']; }");

    // ------------------------------------------------------------
    // 4. Translate Hooks to Macro Containers
    // ------------------------------------------------------------
    $wpMacro = $wpTranslator->translate($wpHook, ['hook' => 'wp_head']);
    $joomlaMacro = $joomlaTranslator->translate($joomlaHook, ['component' => 'com_content']);
    $drupalMacro = $drupalTranslator->translate($drupalHook, ['hook' => 'menu']);

    // ------------------------------------------------------------
    // 5. Register Conditional Macros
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
    // 6. Unified API Access
    // ------------------------------------------------------------
    $wpPost = $wpApi->bridge('get_post', [42]);
    $joomlaUser = $joomlaApi->bridge('JFactory::getUser', []);
    $drupalNode = $drupalApi->bridge('node_load', [123]);

    // ------------------------------------------------------------
    // 7. Unified Template Adaptation
    // ------------------------------------------------------------
    $wpTplCode = '<?php get_header(); ?> <h1><?php the_title(); ?></h1> <?php get_footer(); ?>';
    $joomlaTplCode = '<jdoc:include type="component" />';
    $drupalTplCode = '<?php print $title; ?> <?php print $content; ?>';

    $wpUnified = $wpTpl->adapt($wpTplCode);
    $joomlaUnified = $joomlaTpl->adapt($joomlaTplCode);
    $drupalUnified = $drupalTpl->adapt($drupalTplCode);

    // ------------------------------------------------------------
    // 8. Execute All Conditional Macros
    // ------------------------------------------------------------
    $results = $macroEngine->runAllConditional();

    // ------------------------------------------------------------
    // 9. Output Summary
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

} catch (Exception $e) {
    echo "Error: {$e->getMessage()}\n";
}
?>