<?php if (!isset($hideHeader)) : ?>
<h1><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','Raw information')?></h1>
<?php endif; ?>

<?php if ($item instanceof erLhcoreClassModelESMail) : ?>
    <a class="btn btn-danger btn-xs csfr-required" onclick="return confirm('<?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('kernel/messages','Are you sure?');?>')" href="<?php echo erLhcoreClassDesign::baseurl('elasticsearch/deletemail')?>/<?php echo $item->meta_data['index']?>/<?php echo $item->id?>"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('user/userlist','Delete');?></a>
    <?php include(erLhcoreClassDesign::designtpl('lhkernel/secure_links.tpl.php')); ?>
<?php endif; ?>

<?php if ($item instanceof LiveHelperChatExtension\elasticsearch\providers\Index\RestLog) : ?>
<?php 
$item->meta_msg = json_decode($item->meta_msg, true);
if (isset($item->meta_msg['content']['html']['content']) && isset($item->meta_msg['content']['html']['debug']) && $item->meta_msg['content']['html']['debug'] === true) {
    $item->meta_msg['content']['html']['content'] = json_decode($item->meta_msg['content']['html']['content'],true);
}
?>
<?php endif; ?>

<pre class="fs12" style="overflow: auto; white-space: pre-wrap; word-break: break-all"><?php echo htmlspecialchars(json_encode($item, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE))?></pre>

