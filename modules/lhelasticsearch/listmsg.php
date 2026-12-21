<?php
$tpl = erLhcoreClassTemplate::getInstance('elasticsearch/listmsg.tpl.php');

if (isset($_GET['doSearch'])) {
    $filterParams = erLhcoreClassSearchHandler::getParams(array(
        'customfilterfile' => 'extension/elasticsearch/classes/filter/chat_msg.php',
        'format_filter' => true,
        'use_override' => true,
        'uparams' => $Params['user_parameters_unordered']
    ));
    $filterParams['is_search'] = true;
} else {
    $filterParams = erLhcoreClassSearchHandler::getParams(array(
        'customfilterfile' => 'extension/elasticsearch/classes/filter/chat_msg.php',
        'format_filter' => true,
        'uparams' => $Params['user_parameters_unordered']
    ));
    $filterParams['is_search'] = false;
}

$chatId = (int)$Params['user_parameters']['chat_id'];

$sparams = array();
$sparams['body']['query']['bool']['must'][]['term']['chat_id'] = $chatId;

$append = erLhcoreClassSearchHandler::getURLAppendFromInput($filterParams['input_form']);

// Set date range for archive
$itemsArchive[$chatId] = array();

erLhcoreClassChatArcive::setArchiveAttribute($itemsArchive);

if (isset($itemsArchive[$chatId]) && $itemsArchive[$chatId]['archive'] == true){
    $archive = erLhcoreClassModelChatArchiveRange::fetch($itemsArchive[$chatId]['archive_id']);
    $archive->setTables();
    $chat = erLhcoreClassModelChatArchive::fetch($chatId);
} else {
    $chat = erLhcoreClassModelChat::fetch($chatId);
}

if (!is_object($chat) || !erLhcoreClassChat::hasAccessToRead($chat)) {
    $tpl = erLhcoreClassTemplate::getInstance('lhchat/errors/adminchatnopermission.tpl.php');
    $Result['content'] = $tpl->fetch();
    return;
}

$dateFilter['gte'] = $chat->time;

$pages = new lhPaginator();
$pages->serverURL = erLhcoreClassDesign::baseurl('elasticsearch/listmsg') .'/' . $chatId . $append;
$pages->items_total = erLhcoreClassModelESMsg::getCount($sparams, array('date_index' => $dateFilter));
$pages->setItemsPerPage(30);
$pages->paginate();

if ($pages->items_total > 0) {
    $tpl->set('items', erLhcoreClassModelESMsg::getList(array(
        'offset' => $pages->low,
        'limit' => $pages->items_per_page,
        'body' => array_merge(array(
            'sort' => array(
                'time' => array(
                    'order' => 'asc'
                )
            )
        ), $sparams['body'])
    ),array('date_index' => $dateFilter))
    );
}

$tpl->set('pages', $pages);
$tpl->set('input', $filterParams['input_form']);

$Result['content'] = $tpl->fetch();
$Result['path'] = array(
    array(
        'url' => erLhcoreClassDesign::baseurl('elasticsearch/index'),
        'title' => erTranslationClassLhTranslation::getInstance()->getTranslation('lhelasticsearch/module', 'Elastic Search')
    ),
    array(
        'url' => erLhcoreClassDesign::baseurl('elasticsearch/list'),
        'title' => erTranslationClassLhTranslation::getInstance()->getTranslation('lhelasticsearch/list', 'Chat list')
    ),
    array(
        'title' => erTranslationClassLhTranslation::getInstance()->getTranslation('lhelasticsearch/list', 'Chat messages')
    )
);
