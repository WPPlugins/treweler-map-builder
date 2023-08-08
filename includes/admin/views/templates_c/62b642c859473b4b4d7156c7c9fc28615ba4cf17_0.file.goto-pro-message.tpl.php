<?php
/* Smarty version 3.1.40, created on 2023-07-27 09:08:46
  from 'C:\OSPanel\domains\wp.development\wp-content\plugins\treweler\includes\admin\views\templates\goto-pro-message.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.40',
  'unifunc' => 'content_64c2341edaff81_89355817',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '62b642c859473b4b4d7156c7c9fc28615ba4cf17' => 
    array (
      0 => 'C:\\OSPanel\\domains\\wp.development\\wp-content\\plugins\\treweler\\includes\\admin\\views\\templates\\goto-pro-message.tpl',
      1 => 1690368956,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_64c2341edaff81_89355817 (Smarty_Internal_Template $_smarty_tpl) {
if ($_smarty_tpl->tpl_vars['position']->value === 'tab') {?><div class="twer-gotopro-blank-tab"></div><?php }?>
<div class="twer-gotopro <?php echo $_smarty_tpl->tpl_vars['class']->value;?>
">
    <div class="twer-gotopro__message">
        <div class="twer-gotopro__message__icon"><img src="<?php echo $_smarty_tpl->tpl_vars['icon']->value;?>
" alt=""></div>
        <div class="twer-gotopro__message__title"><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</div>
        <div class="twer-gotopro__message__description"><p><?php echo $_smarty_tpl->tpl_vars['description']->value;?>
</p></div>
        <a href="<?php echo $_smarty_tpl->tpl_vars['link']->value['url'];?>
" class="twer-gotopro__message__link" title="<?php echo $_smarty_tpl->tpl_vars['link']->value['title'];?>
"><?php echo $_smarty_tpl->tpl_vars['link']->value['title'];?>
</a>
    </div>
</div>
<?php }
}
