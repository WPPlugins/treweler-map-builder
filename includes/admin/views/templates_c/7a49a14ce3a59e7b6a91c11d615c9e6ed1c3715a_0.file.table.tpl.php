<?php
/* Smarty version 3.1.40, created on 2023-07-27 09:08:53
  from 'C:\OSPanel\domains\wp.development\wp-content\plugins\treweler\includes\admin\views\templates\table.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.40',
  'unifunc' => 'content_64c23425a17724_86051263',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7a49a14ce3a59e7b6a91c11d615c9e6ed1c3715a' => 
    array (
      0 => 'C:\\OSPanel\\domains\\wp.development\\wp-content\\plugins\\treweler\\includes\\admin\\views\\templates\\table.tpl',
      1 => 1690362982,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:fields.tpl' => 2,
  ),
),false)) {
function content_64c23425a17724_86051263 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="table-responsive">
    <table class="<?php echo $_smarty_tpl->tpl_vars['settings']->value['table_class'];?>
">
        <tbody>
        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['fields']->value, 'field');
$_smarty_tpl->tpl_vars['field']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['field']->value) {
$_smarty_tpl->tpl_vars['field']->do_else = false;
?>
            <tr data-row-id="<?php echo $_smarty_tpl->tpl_vars['field']->value['row_id'];?>
" <?php if (!empty($_smarty_tpl->tpl_vars['field']->value['row_class'])) {?>class="<?php echo $_smarty_tpl->tpl_vars['field']->value['row_class'];?>
"<?php }?> <?php echo $_smarty_tpl->tpl_vars['field']->value['row_atts'];?>
>
                <?php if ($_smarty_tpl->tpl_vars['field']->value['type'] === 'message') {?>
                    <td class="<?php echo $_smarty_tpl->tpl_vars['settings']->value['table_td_class'];?>
" <?php echo $_smarty_tpl->tpl_vars['field']->value['style'];?>
><?php echo $_smarty_tpl->tpl_vars['field']->value['value'];?>
</td>
                <?php } else { ?>
                    <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['label']))) {?>
                        <th class="<?php echo $_smarty_tpl->tpl_vars['settings']->value['table_th_class'];?>
 <?php echo $_smarty_tpl->tpl_vars['field']->value['labelThClass'];?>
">
                            <div class="twer-cell__label">
                            <?php if ('group' === $_smarty_tpl->tpl_vars['field']->value['type']) {?>
                                <?php echo $_smarty_tpl->tpl_vars['field']->value['label'];?>

                            <?php } else { ?>
                                <label for="<?php echo $_smarty_tpl->tpl_vars['field']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['field']->value['label'];?>
</label>
                            <?php }?>

                                <?php if ($_smarty_tpl->tpl_vars['field']->value['labelThDescription']) {?><div class="twer-cell__description"><?php echo $_smarty_tpl->tpl_vars['field']->value['labelThDescription'];?>
</div><?php }?>
                            </div>

                        </th>
                    <?php }?>
                    <td class="<?php echo $_smarty_tpl->tpl_vars['settings']->value['table_td_class'];?>
">
                        <div class="form-row align-items-stretch">
                            <?php if ('group' === $_smarty_tpl->tpl_vars['field']->value['type']) {?>
                                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['field']->value['group'], 'field_in_group');
$_smarty_tpl->tpl_vars['field_in_group']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['field_in_group']->value) {
$_smarty_tpl->tpl_vars['field_in_group']->do_else = false;
?>
                                    <?php $_smarty_tpl->_subTemplateRender('file:fields.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('field'=>$_smarty_tpl->tpl_vars['field_in_group']->value), 0, true);
?>
                                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                            <?php } else { ?>
                                <?php $_smarty_tpl->_subTemplateRender('file:fields.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('field'=>$_smarty_tpl->tpl_vars['field']->value), 0, true);
?>
                            <?php }?>

                            <?php if (!empty($_smarty_tpl->tpl_vars['field']->value['row_controls'])) {?>
                                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['field']->value['row_controls'], 'control');
$_smarty_tpl->tpl_vars['control']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['control']->value) {
$_smarty_tpl->tpl_vars['control']->do_else = false;
?>
                                    <?php echo $_smarty_tpl->tpl_vars['control']->value;?>

                                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
                            <?php }?>
                        </div>
                    </td>
                <?php }?>
            </tr>
        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </tbody>
    </table>
</div>
<?php }
}
