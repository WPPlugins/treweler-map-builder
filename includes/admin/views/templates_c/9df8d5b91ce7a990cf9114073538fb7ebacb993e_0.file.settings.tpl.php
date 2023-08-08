<?php
/* Smarty version 3.1.40, created on 2023-07-27 09:08:44
  from 'C:\OSPanel\domains\wp.development\wp-content\plugins\treweler\includes\admin\views\templates\settings.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.40',
  'unifunc' => 'content_64c2341cf3a333_76916874',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9df8d5b91ce7a990cf9114073538fb7ebacb993e' => 
    array (
      0 => 'C:\\OSPanel\\domains\\wp.development\\wp-content\\plugins\\treweler\\includes\\admin\\views\\templates\\settings.tpl',
      1 => 1690362972,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_64c2341cf3a333_76916874 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="wrap">
    <h1><?php echo get_admin_page_title(null);?>
</h1>
    <hr class="wp-header-end">
    
        <?php echo settings_errors(null);?>

    
    <form method="post" action="options.php">
        <?php echo settings_fields('treweler-options');?>

        <div class="twer-root">
            <div class="twer-settings">
                <div class="twer-settings__body">
                    <div class="container-fluid p-0">
                        <div class="row">
                            <div class="col-md-3 col-lg-3 col-xl-2 pr-md-0">
                                <nav class="twer-tabs">
                                    <div class="nav nav-tabs" id="twer-nav-tab" role="tablist">
                                        <a class="nav-item nav-link active" id="twer-nav-general-tab" data-toggle="tab" href="#twer-nav-general" role="tab" aria-controls="twer-nav-general" aria-selected="true">General</a>
                                        <a class="nav-item nav-link" id="twer-nav-css-tab" data-toggle="tab" href="#twer-nav-css" role="tab" aria-controls="twer-nav-css" aria-selected="true">Additional CSS</a>
                                    </div>
                                </nav>
                            </div>
                            <div class="col-md-9 col-lg-9 col-xl-10 pl-md-0">
                                <div class="tab-content" id="twer-Nav-tabContent">
                                    <div class="tab-pane fade show active" id="twer-nav-general" role="tabpanel" aria-labelledby="twer-nav-popup-tab">
                                        <div class="table-responsive">
                                            <?php echo twer_do_settings_sections('treweler-settings');?>

                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="twer-nav-css" role="tabpanel" aria-labelledby="twer-nav-popup-tab">
                                        <textarea id="js-twer-editor-textarea" class="d-none" rows="30" cols="8" name="treweler[css]"><?php echo $_smarty_tpl->tpl_vars['css']->value;?>
</textarea>
                                        <div id="js-twer-editor"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php echo submit_button(null);?>

    </form>
</div>
<?php }
}
