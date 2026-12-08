
<div id="tabs" role="tabpanel" class="pt-0">

    <?php if (isset($Result['path'])) :
        $pathElementCount = count($Result['path'])-1;
        if ($pathElementCount >= 0): ?>
            <div id="path-container" style="margin-left: -8px;margin-right: -7px" ng-non-bindable>
                <ul class="breadcrumb rounded-0 border-bottom p-2 mb-0" itemscope itemtype="http://data-vocabulary.org/Breadcrumb">
                    <li class="breadcrumb-item"><a rel="home" itemprop="url" href="<?php echo erLhcoreClassDesign::baseurl()?>"><span itemprop="title"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('pagelayout/pagelayout','Home')?></span></a></li>
                    <?php foreach ($Result['path'] as $key => $pathItem) : if (isset($pathItem['url']) && $pathElementCount != $key) { ?><li class="breadcrumb-item" itemscope itemtype="http://data-vocabulary.org/Breadcrumb"><a href="<?php echo $pathItem['url']?>" itemprop="url"><span itemprop="title"><?php echo htmlspecialchars(htmlspecialchars_decode($pathItem['title'],ENT_QUOTES))?></span></a></li><?php } else { ?><li class="breadcrumb-item" itemscope itemtype="http://data-vocabulary.org/Breadcrumb"><span itemprop="title"><?php echo htmlspecialchars(htmlspecialchars_decode($pathItem['title'], ENT_QUOTES))?></span></li><?php }; ?><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    <?php endif;?>

<ul class="nav nav-pills" role="tablist" data-remember="true">
	<li role="presentation" class="nav-item"><a class="nav-link<?php if ($tab == '' || $tab == 'chats') : ?> active<?php endif;?>" href="#chats" aria-controls="chats" role="tab" data-bs-toggle="tab"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('user/account','Chats');?></a></li>
	<?php if (isset($can_list_msg) && $can_list_msg === true) : ?>
	<li role="presentation" class="nav-item"><a class="non-focus nav-link<?php if ($tab == 'messages') : ?> active<?php endif;?>" href="#messages" aria-controls="messages" role="tab" data-bs-toggle="tab" ><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('user/account','Messages');?></a></li>
	<?php endif; ?>
</ul>

<div class="tab-content ps-2">
	<div role="tabpanel" class="tab-pane <?php if ($tab == '' || $tab == 'chats') : ?>active<?php endif;?>" id="chats">
		<?php include(erLhcoreClassDesign::designtpl('elasticsearch/parts/filter.tpl.php')); ?>
	   	<?php if ($tab == 'chats') : ?>
            <?php if (isset($pages) && $pages->items_total > 0): $maskVisitorChat = (int)erLhcoreClassModelChatConfig::fetch('guardrails_enabled')->current_value == 1 && !erLhcoreClassUser::instance()->hasAccessTo('lhchat', 'see_sensitive_information'); ?>
            	<table class="table table-sm mt-1 list-links" id="chat-list-table">
            		<thead>
            			<tr>
            			    <th width="8%"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','Chat ID')?></th>
            			    <th width="1%" nowrap>
                                <?php include(erLhcoreClassDesign::designtpl('elasticsearch/list/nick_title.tpl.php')); ?>
                            </th>
            			    <th width="65%"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','Highlight')?></th>

                            <?php include(erLhcoreClassDesign::designtpl('elasticsearch/lists_chats_parts/additional_chat_column.tpl.php'));?>

            			    <th width="21%"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','Department')?></th>
            			    <th width="1%"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','Time')?></th>
            			    <th width="1%"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','Bot')?></th>
            			    <th width="1%"></th>
            			</tr>  
            		</thead>
            		<?php foreach ($items as $item) : ?>
            		    <tr data-chat-id="<?php echo $item->chat_id?>" class="chat-row-tr" id="chat-row-tr-<?php echo $item->chat_id?>">
            		        <td nowrap="nowrap">

                            <?php $chat = $item;?>
                            <?php include(erLhcoreClassDesign::designtpl('lhchat/lists/icons_additional.tpl.php')); ?>

                            <?php foreach ($chat->aicons as $aicon) : ?>
                                <?php if (isset($aicon['i']) && strpos($aicon['i'],'/') !== false) : ?>
                                    <img class="me-1" title="<?php isset($aicon['t']) ? print htmlspecialchars($aicon['t']) : htmlspecialchars($aicon['i'])?>" src="<?php echo $aicon['i'];?>" />
                                <?php else : ?>
                                    <i class="material-icons" style="color: <?php isset($aicon['c']) ? print htmlspecialchars($aicon['c']) : print '#6c757d'?>" title="<?php isset($aicon['t']) ? print htmlspecialchars($aicon['t']) : htmlspecialchars($aicon['i'])?>"><?php isset($aicon['i']) ? print htmlspecialchars($aicon['i']) : htmlspecialchars(is_string($aicon) ? $aicon : json_encode($aicon))?></i>
                                <?php endif; ?>
                            <?php endforeach; ?>

                            <?php $chatArchivePreview = false; if (isset($itemsArchive[$item->chat_id]) && $itemsArchive[$item->chat_id]['archive'] == true) : $chatArchivePreview = true;?>
                                <a data-keyword="<?php echo htmlspecialchars($input->keyword)?>" id="preview-item-<?php echo $item->chat_id?>" data-list-navigate="true" onclick="lhc.previewChatArchive(<?php echo $itemsArchive[$item->chat_id]['archive_id']?>,<?php echo $item->chat_id?>,this)"><i class="material-icons">info_outline</i></a>
                                <a class="action-image material-icons" data-title="<?php echo htmlspecialchars($item->nick,ENT_QUOTES);?>" onclick="<?php if (isset($itemsArchive[$item->chat_id]) && $itemsArchive[$item->chat_id]['archive'] == true) : ?>lhinst.startChatNewWindowArchive('<?php echo $itemsArchive[$item->chat_id]['archive_id']?>','<?php echo $item->chat_id;?>',$(this).attr('data-title'))<?php else : ?>lhinst.startChatNewWindow('<?php echo $item->chat_id;?>',$(this).attr('data-title'))<?php endif;?>" title="<?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('chat/pendingchats','Open in a new window');?>">open_in_new</a>
                                <a <?php if ($chat->nc != '') : ?>style="color: <?php echo htmlspecialchars($chat->nc)?>"<?php endif;?> href="<?php echo erLhcoreClassDesign::baseurl('chatarchive/viewarchivedchat')?>/<?php echo $itemsArchive[$item->chat_id]['archive_id']?>/<?php echo $item->chat_id;?>"><?php echo $item->chat_id?></a>
                            <?php else : ?>
                                <a data-keyword="<?php echo htmlspecialchars($input->keyword)?>" id="preview-item-<?php echo $item->chat_id?>" data-list-navigate="true" onclick="lhc.previewChat(<?php echo $item->chat_id?>,this)"><i class="material-icons">info_outline</i></a>
                                <a class="action-image material-icons" data-title="<?php echo htmlspecialchars($item->nick,ENT_QUOTES);?>" onclick="<?php if (isset($itemsArchive[$item->chat_id]) && $itemsArchive[$item->chat_id]['archive'] == true) : ?>lhinst.startChatNewWindowArchive('<?php echo $itemsArchive[$item->chat_id]['archive_id']?>','<?php echo $item->chat_id;?>',$(this).attr('data-title'))<?php else : ?>lhinst.startChatNewWindow('<?php echo $item->chat_id;?>',$(this).attr('data-title'))<?php endif;?>" title="<?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('chat/pendingchats','Open in a new window');?>">open_in_new</a>
                                <a class="chat-link" <?php if ($chat->nc != '') : ?>style="color: <?php echo htmlspecialchars($chat->nc)?>"<?php endif;?> href="#/chat-id-<?php echo $item->chat_id?>"><?php echo $item->chat_id?></a>
                            <?php endif; ?>

                            <?php if (erLhcoreClassUser::instance()->hasAccessTo('lhelasticsearch','configure')) : ?>
                                <a <?php if ($chat->nc != '') : ?>style="color: <?php echo htmlspecialchars($chat->nc)?>"<?php endif;?> title="Raw information" href="<?php echo erLhcoreClassDesign::baseurl('elasticsearch/raw')?>/<?php echo $item->meta_data['index']?>/<?php echo $item->id?>"><i class="material-icons">&#xE86F;</i></a>
                            <?php endif; ?>
            		        </td>
            		        <td nowrap="nowrap" ng-non-bindable <?php if ($chat->nc != '') : ?>style="color: <?php echo htmlspecialchars($chat->nc)?>"<?php endif;?> <?php if ($chat->nb == 1) : ?>class="fw-bold"<?php endif;?> >
                                <?php include(erLhcoreClassDesign::designtpl('elasticsearch/list/nick.tpl.php')); ?>
                                <?php if ($chat->priority > 0) : ?><span class="text-muted fs11" title="<?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('chat/lists','Priority');?>"><span class="material-icons me-0">label</span><?php echo $chat->priority?></span><?php endif; ?>
                                <span class="text-muted fs11 ms-1" title="<?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('chat/lists','Messages count');?>"><span class="material-icons">message</span><?php echo (int)$chat->all_msg_count?></span>
                            </td>
                            <td ng-non-bindable>
                                <?php if (isset($item->meta_data['highlight'])) : ?>
                                <a class="abbr-list-general action-image preview-list preview-item-<?php echo $item->chat_id?>" data-keyword="<?php echo htmlspecialchars($input->keyword)?>" href="#!#es-highlight-chat-<?php echo $item->chat_id?>" onclick="<?php if ($chatArchivePreview == true) : ?>lhc.previewChatArchive(<?php echo $itemsArchive[$item->chat_id]['archive_id']?>,<?php echo $item->chat_id?>,this)<?php else : ?>lhc.previewChat(<?php echo $item->chat_id?>,this)<?php endif;?>">
                                    <?php foreach ($item->meta_data['highlight'] as $field => $fields) :
                                        $fieldMaskParams = ($maskVisitorChat && !in_array($field, array('msg_system', 'msg_bot', 'msg_operator', 'caption_op', 'caption_ocr_op')))
                                            ? array('dep_id' => $item->dep_id, 'type' => \LiveHelperChat\Models\LHCAbstract\ChatMessagesGhosting::MSG_TYPE_VISITOR_TO_OPERATOR)
                                            : null;
                                        $highlightText = erLhcoreClassElasticSearchView::renderHighlight($fields, $fieldMaskParams); ?>
                                        <div>
                                            <?php if ($field == 'msg_system') : ?>
                                                <i class="fw-bold">System:</i>
                                            <?php elseif ($field == 'msg_bot') : ?>
                                                <i class="fw-bold">Bot:</i>
                                            <?php elseif ($field == 'msg_operator') : ?>
                                                <i class="fw-bold">Operator:</i>
                                            <?php elseif ($field == 'caption_user') : ?>
                                                <i class="fw-bold"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('chat/lists/search_panel','Visitor file captions');?>:</i>
                                            <?php elseif ($field == 'caption_op') : ?>
                                                <i class="fw-bold"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('chat/lists/search_panel','Operator file captions');?>:</i>
                                            <?php elseif ($field == 'caption_ocr_user') : ?>
                                                <i class="fw-bold"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('chat/lists/search_panel','Visitor file OCR text');?>:</i>
                                            <?php elseif ($field == 'caption_ocr_op') : ?>
                                                <i class="fw-bold"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('chat/lists/search_panel','Operator file OCR text');?>:</i>
                                            <?php else : ?>
                                                <i class="fw-bold">Visitor:</i>
                                            <?php endif; ?>
                                            <?php echo $highlightText;?></div>
                                    <?php endforeach; ?>
                                </a>
                                <?php endif; ?>
                                <?php if (is_array($item->subjects) && !empty($item->subjects)) : ?>
                                <div>
                                    <?php foreach ($item->subjects as $subject) : ?>
                                        <span class="badge bg-info mx-1" ng-non-bindable <?php if ($subject->color != '') : ?>style="background-color:#<?php echo htmlspecialchars($subject->color)?>!important;" <?php endif;?>><?php echo htmlspecialchars($subject)?></span>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </td>
                            <?php include(erLhcoreClassDesign::designtpl('lhchat/lists_chats_parts/additional_chat_column_row.tpl.php'));?>
                            <td><?php echo htmlspecialchars($item->department)?></td>
            		        <td nowrap="nowrap"><?php echo date(erLhcoreClassModule::$dateDateHourFormat, $item->time/1000)?></td>
            		        <td ng-non-bindable>
                                <?php if ($item->bot) : ?>
                                    <?php if (!empty($item->bot->short_name)) : ?>
                                        <?php echo htmlspecialchars($item->bot->short_name); ?>
                                    <?php else : ?>
                                        <?php echo htmlspecialchars($item->gbot_id); ?>
                                    <?php endif; ?>
                                <?php endif;?>
                            </td>
                            <?php if (erLhcoreClassUser::instance()->hasAccessTo('lhelasticsearch','configure')) : ?>
            		        <td title="<?php echo htmlspecialchars($item->meta_data['index'])?>">
            		            <a class="btn btn-danger btn-xs csfr-required" onclick="return confirm('<?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('kernel/messages','Are you sure?');?>')" href="<?php echo erLhcoreClassDesign::baseurl('elasticsearch/delete')?>/<?php echo $item->meta_data['index']?>/<?php echo $item->id?>"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('user/userlist','Delete');?></a>
            		        </td>
                            <?php endif; ?>
            		    </tr>
            		<?php endforeach; ?>
            	</table>
            
            	<?php include(erLhcoreClassDesign::designtpl('lhkernel/secure_links.tpl.php')); ?>
            
            	<?php include(erLhcoreClassDesign::designtpl('lhkernel/paginator.tpl.php')); ?>

                <script>
                    $( document ).ready(function() {
                        $('#chat-list-table a.chat-link').click(function(event){
                            window.location.href = event.currentTarget.href;
                            ee.emitEvent('svelteOpenChat',[window.location.hash.split('chat-id-')[1]]);
                            event.preventDefault(); // Prevent the default behavior (opening a new tab)
                        })
                    });
                </script>

            <?php else: ?>

            <br>
            <div class="alert alert-info"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','No records were found or search was not executed yet!')?></div>

            <?php endif; ?>
        <?php endif; ?>
    </div>
    <?php if (isset($can_list_msg) && $can_list_msg === true) : ?>
    <div role="tabpanel" class="tab-pane <?php if ($tab == 'messages') : ?>active<?php endif;?>" id="messages">
        <?php include(erLhcoreClassDesign::designtpl('elasticsearch/parts/filter_msg.tpl.php')); ?>
        
        <?php if ($tab == 'messages') : ?>
        
            <?php if ($pages->items_total > 0): ?>            
            <table class="table">
        		<thead>
        			<tr>
        			    <th width="30%"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','Chat ID')?></th>
        			    <th width="30%"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','Time')?></th>
        			    <th width="30%"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','Message')?></th>
        			    <th width="30%"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','User ID')?></th>
        			    <th width="30%"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','Indice')?></th>
        			</tr>
        		</thead>
        		<?php foreach ($items as $item) : ?>
        		    <tr>
        		        <td>
        		        <a class="action-image material-icons" data-title="<?php echo htmlspecialchars('Visitor',ENT_QUOTES);?>" onclick="lhinst.startChatNewWindow('<?php echo $item->chat_id;?>',$(this).attr('data-title'))" title="<?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('chat/pendingchats','Open in a new window');?>">open_in_new</a>
                    	      
        		        <a href="#" onclick="lhc.previewChat(<?php echo $item->chat_id?>)"><i class="material-icons">info_outline</i><?php echo $item->chat_id?>
        		        </td>
        		        <td><?php echo date(erLhcoreClassModule::$dateDateHourFormat, $item->time/1000)?></td>
        		        <td><?php echo htmlspecialchars($item->msg)?></td>
        		        <td><?php echo htmlspecialchars($item->user_id)?></td>        		       
        		        <td><?php echo htmlspecialchars($item->meta_data['index'])?></td>
        		    </tr>
        		<?php endforeach; ?>
        	</table>
        	
        	<?php include(erLhcoreClassDesign::designtpl('lhkernel/paginator.tpl.php')); ?>
            
            <?php else: ?>
                <br>
                <div class="alert alert-info"><?php echo erTranslationClassLhTranslation::getInstance()->getTranslation('elasticsearch/admin','No records were found or search was not executed yet!')?></div>
            <?php endif; ?>
        <?php endif; ?>
        
        
    </div>
    <?php endif; ?>
</div>

</div>