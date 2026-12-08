<?php
#[\AllowDynamicProperties]
class erLhcoreClassElasticSearchView
{
    // View edit handler
    public static function editView($params) {
        if ($params['search']->scope == 'eschat') {
            $append = erLhcoreClassSearchHandler::getURLAppendFromInput($params['search']->params_array['input_form'],false,[],['keyword']);
            erLhcoreClassModule::redirect('elasticsearch/list', '/(view)/' . $params['search']->id . $append['append'] . (!empty($append['query']) ? '?' .  $append['query'] : ''));
            exit;
        } elseif ($params['search']->scope == 'esmail') {
            $append = erLhcoreClassSearchHandler::getURLAppendFromInput($params['search']->params_array['input_form'],false,[],['keyword']);
            erLhcoreClassModule::redirect('elasticsearch/listmail', '/(view)/' . $params['search']->id . $append['append'] . (!empty($append['query']) ? '?' .  $append['query'] : ''));
            exit;
        }
    }

    // Update view handler
    public static function exportView($params) {
        if ($params['search']->scope == 'eschat')
        {
            $tpl = erLhcoreClassTemplate::getInstance('lhchat/export_config.tpl.php');
            $append = erLhcoreClassSearchHandler::getURLAppendFromInput($params['search']->params_array['input_form'],false,[],['keyword']);
            $tpl->set('action_url', erLhcoreClassDesign::baseurl('elasticsearch/list') . $append['append']);
            $tpl->set('query_url', $append['query']);
            echo $tpl->fetch();
            exit;
        } else if ($params['search']->scope == 'esmail') {
            $tpl = erLhcoreClassTemplate::getInstance('lhmailconv/export_config.tpl.php');
            $append = erLhcoreClassSearchHandler::getURLAppendFromInput($params['search']->params_array['input_form'],false,[],['keyword']);
            $tpl->set('action_url', erLhcoreClassDesign::baseurl('elasticsearch/listmail') . $append['append']);
            $tpl->set('query_url', $append['query']);
            echo $tpl->fetch();
            exit;
        }
    }

    public static function updateView($params) {
        if ($params['search']->scope == 'eschat')
        {
            $dateFilter = [];

            if ($params['search']->days > 0) {
                $dateFilter['gte'] = time() - $params['search']->days * 24 * 3600;
            }

            if (isset($params['search']->params_array['sparams']['body']['query']['bool']['must'])) {
                $mustPresent = $params['search']->params_array['sparams']['body']['query']['bool']['must'];
                foreach ($mustPresent as $indexMust => $mustItem) {
                    if (isset($mustItem['terms']['dep_id']) || isset($mustItem['terms']['user_id']) || isset($mustItem['range']['time'])) {
                        unset($mustPresent[$indexMust]);
                    }
                }
                self::applyDynamicFilter($mustPresent, (object)$params['search']->params_array['input_form'], ['user_attr' => 'user_id']);
            }

            $filterSearch = $params['search']->params_array['filter'];
            $params['search']->getDateRangeFilter($filterSearch);

            if (isset($filterSearch['filtergte']['time'])) {
                $mustPresent[] = ['range' => ['time' => ['gte' => $filterSearch['filtergte']['time'] * 1000]]];
            }

            if (isset($filterSearch['filterlte']['time'])) {
                $mustPresent[] = ['range' => ['time' => ['lte' => $filterSearch['filterlte']['time'] * 1000]]];
            }

            if (isset($mustPresent) && !empty($mustPresent)) {
                $params['search']->params_array['sparams']['body']['query']['bool']['must'] = array_values($mustPresent);
            } else {
                $params['search']->params_array['sparams']['body']['query']['bool']['must'] = [];
            }

            if ($params['search']->user_id > 0) {
                $user = erLhcoreClassModelUser::fetch($params['search']->user_id);
                self::getDepartmentLimitation(['user' => $user, 'sparams' => & $params['search']->params_array['sparams'], 'check_list_permissions' => true, 'check_list_scope' => 'chats']);
            }

            $totalRecords = erLhcoreClassModelESChat::getCount($params['search']->params_array['sparams'], array('date_index' => $dateFilter));

            $params['search']->updated_at = time();

            if ($params['search']->total_records != $totalRecords) {
                $params['search']->total_records = $totalRecords;
                $params['search']->updateThis(['update' => ['updated_at','total_records']]);
            } else {
                $params['search']->updateThis(['update' => ['updated_at']]);
            }

        } else if ($params['search']->scope == 'esmail') {
            $dateFilter = [];

            if ($params['search']->days > 0) {
                $dateFilter['gte'] = time() - $params['search']->days * 24 * 3600;
            }

            if (isset($params['search']->params_array['sparams']['body']['query']['bool']['must'])) {
                $mustPresent = $params['search']->params_array['sparams']['body']['query']['bool']['must'];
                foreach ($mustPresent as $indexMust => $mustItem) {
                    if (isset($mustItem['terms']['dep_id']) || isset($mustItem['terms']['conv_user_id']) || isset($mustItem['range']['time'])) {
                        unset($mustPresent[$indexMust]);
                    }
                }

                self::applyDynamicFilter($mustPresent, (object)$params['search']->params_array['input_form'], ['user_attr' => 'conv_user_id']);
            }

            // Re-format date filter on relative date
            $filterSearch = $params['search']->params_array['filter'];
            $params['search']->getDateRangeFilter($filterSearch);

            if (isset($filterSearch['filtergte']['time'])) {
                $mustPresent[] = ['range' => ['time' => ['gte' => $filterSearch['filtergte']['time'] * 1000]]];
            }

            if (isset($filterSearch['filterlte']['time'])) {
                $mustPresent[] = ['range' => ['time' => ['lte' => $filterSearch['filterlte']['time'] * 1000]]];
            }

            if (isset($mustPresent) && !empty($mustPresent)) {
                $params['search']->params_array['sparams']['body']['query']['bool']['must'] = array_values($mustPresent);
            } else {
                $params['search']->params_array['sparams']['body']['query']['bool']['must'] = [];
            }

            if ($params['search']->user_id > 0) {
                $user = erLhcoreClassModelUser::fetch($params['search']->user_id);
                self::getDepartmentLimitation(['user' => $user, 'sparams' => & $params['search']->params_array['sparams'], 'check_list_permissions' => true, 'check_list_scope' => 'chats']);
            }

            $totalRecords = erLhcoreClassModelESMail::getCount($params['search']->params_array['sparams'], array('date_index' => $dateFilter));

            $params['search']->updated_at = time();

            if ($params['search']->total_records != $totalRecords) {
                $params['search']->total_records = $totalRecords;
                $params['search']->updateThis(['update' => ['updated_at','total_records']]);
            } else {
                $params['search']->updateThis(['update' => ['updated_at']]);
            }
        }

    }

    public static function getDepartmentLimitation($params = array()) {
        
        if (!isset($params['sparams'])) {
            throw new InvalidArgumentException('sparams parameter is required for Elasticsearch filtering');
        }

        $sparams = &$params['sparams'];
        
        // Ensure sparams has the proper structure for Elasticsearch queries
        if (!isset($sparams['body'])) {
            $sparams['body'] = array();
        }
        if (!isset($sparams['body']['query'])) {
            $sparams['body']['query'] = array();
        }
        if (!isset($sparams['body']['query']['bool'])) {
            $sparams['body']['query']['bool'] = array();
        }
        if (!isset($sparams['body']['query']['bool']['must'])) {
            $sparams['body']['query']['bool']['must'] = array();
        }

        if (!isset($params['user'])) {
            $currentUser = erLhcoreClassUser::instance();
            $userData = $currentUser->getUserData(true);
            $userId = $currentUser->getUserID();
        } else {
            $userData = $params['user'];
            $userId = $userData->id;
        }

        $userIdField = 'user_id';
        
        // Determine the user field based on scope
        if (isset($params['check_list_scope']) && $params['check_list_scope'] == 'mails') {
            $userIdField = 'conv_user_id';
        }

        if (isset($params['check_list_permissions'])) {

            $scope = 'chats';
            $module = 'lhchat';

            if (isset($params['check_list_scope']) && $params['check_list_scope'] == 'mails'){
                $scope = 'mails';
                $module = 'lhmailconv';
            }

            $currentUserId = isset($params['rest_api']) ? erLhcoreClassRestAPIHandler::getUserId() : $userId;

            if ((isset($params['rest_api']) && !erLhcoreClassRestAPIHandler::hasAccessTo($module,'list_all_'.$scope)) || (!isset($params['rest_api']) && !erLhcoreClassRole::hasAccessTo($userId, $module, 'list_all_'.$scope))) {

                if ((isset($params['rest_api']) && !erLhcoreClassRestAPIHandler::hasAccessTo($module,'list_my_'.$scope)) || (!isset($params['rest_api']) && erLhcoreClassRole::hasAccessTo($userId, $module, 'list_my_'.$scope))) {

                    // User can only see their own records
                    $sparams['body']['query']['bool']['must'][]['term'][$userIdField] = (int)$currentUserId;

                    if ((isset($params['rest_api']) && !erLhcoreClassRestAPIHandler::hasAccessTo($module,'list_pending_'.$scope)) || (!isset($params['rest_api']) && erLhcoreClassRole::hasAccessTo($userId, $module, 'list_pending_'.$scope))) {
                        // User can see their own records OR pending records (user_id = 0 AND status = 0)
                        // Remove the previous term filter and add a bool should query
                        array_pop($sparams['body']['query']['bool']['must']);
                        
                        $sparams['body']['query']['bool']['must'][]['bool']['should'] = [
                            ['term' => [$userIdField => (int)$currentUserId]],
                            ['bool' => [
                                'must' => [
                                    ['term' => [$userIdField => 0]],
                                    ['term' => ['status' => 0]]
                                ]
                            ]]
                        ];
                        $sparams['body']['query']['bool']['must'][count($sparams['body']['query']['bool']['must'])-1]['bool']['minimum_should_match'] = 1;
                    }
                } else {
                    // User has no access to any records
                    $sparams['body']['query']['bool']['must'][]['term'][$userIdField] = -999; // Force no results
                }
            }
        }

        // Apply department limitations
        if ( $userData->all_departments == 0 )
        {
            $userDepartaments = erLhcoreClassUserDep::getUserDepartaments($userId, $userData->cache_version);

            if (isset($params['explicit']) && $params['explicit'] === true && in_array(-1,$userDepartaments)) {
                unset($userDepartaments[array_search(-1, $userDepartaments)]);
            }

            if (count($userDepartaments) == 0) {
                // User has no department access, force no results
                $sparams['body']['query']['bool']['must'][]['term']['dep_id'] = -999;
            } else {
                // User has access to specific departments
                $sparams['body']['query']['bool']['must'][]['terms']['dep_id'] = $userDepartaments;
            }
        }

        return true;
    }

    public static function applyDynamicFilter( & $termsFilter, $input, $attrOptions)
    {
        // User ids, group, group ids
        if (isset($input->group_ids) && is_array($input->group_ids) && !empty($input->group_ids)) {

            erLhcoreClassChat::validateFilterIn($input->group_ids);

            $db = ezcDbInstance::get();
            $stmt = $db->prepare('SELECT user_id FROM lh_groupuser WHERE group_id IN (' . implode(',',$input->group_ids) .')');
            $stmt->execute();
            $userIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($userIds)) {
                $termsFilter[]['terms'][$attrOptions['user_attr']] = $userIds;
            }
        }

        if (isset($input->user_ids) && is_array($input->user_ids) && !empty($input->user_ids)) {
            erLhcoreClassChat::validateFilterIn($input->user_ids);
            $termsFilter[]['terms'][$attrOptions['user_attr']] = $input->user_ids;
        }

        if (isset($input->group_id) && is_numeric($input->group_id) && $input->group_id > 0 ) {
            $db = ezcDbInstance::get();
            $stmt = $db->prepare('SELECT user_id FROM lh_groupuser WHERE group_id = :group_id');
            $stmt->bindValue( ':group_id', $input->group_id, PDO::PARAM_INT);
            $stmt->execute();
            $userIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($userIds)) {
                $termsFilter[]['terms'][$attrOptions['user_attr']] = $userIds;
            }
        }

        if (trim((string)$input->department_group_id) != '') {
            $db = ezcDbInstance::get();
            $stmt = $db->prepare('SELECT dep_id FROM lh_departament_group_member WHERE dep_group_id = :group_id');
            $stmt->bindValue( ':group_id', $input->department_group_id, PDO::PARAM_INT);
            $stmt->execute();
            $depIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($depIds)) {
                $termsFilter[]['terms']['dep_id'] = $depIds;
            }
        }

        if (isset($input->department_group_ids) && is_array($input->department_group_ids) && !empty($input->department_group_ids)) {

            erLhcoreClassChat::validateFilterIn($input->department_group_ids);

            $db = ezcDbInstance::get();
            $stmt = $db->prepare('SELECT dep_id FROM lh_departament_group_member WHERE dep_group_id IN (' . implode(',',$input->department_group_ids) . ')');
            $stmt->execute();
            $depIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($depIds)) {
                $termsFilter[]['terms']['dep_id'] = $depIds;
            }
        }

        if (isset($input->department_ids) && is_array($input->department_ids) && !empty($input->department_ids)) {
            erLhcoreClassChat::validateFilterIn($input->department_ids);
            $termsFilter[]['terms']['dep_id'] = $input->department_ids;
        }
    }

    // Load view handler
    public static function loadView($params)
    {
        $search = $params['search'];

        if ($search->scope == 'eschat') {
            $tpl = erLhcoreClassTemplate::getInstance('lhviews/eschat.tpl.php');
            $tpl->set('search', $search);

            $dateFilter = [];

            if ($search->days > 0) {
                $dateFilter['gte'] = time() - $search->days * 24 * 3600;
            }

            if (isset($search->params_array['sparams']['body']['query']['bool']['must'])) {
                $mustPresent = $search->params_array['sparams']['body']['query']['bool']['must'];
                foreach ($mustPresent as $indexMust => $mustItem) {
                    if (isset($mustItem['terms']['dep_id']) || isset($mustItem['terms']['user_id']) || isset($mustItem['range']['time'])) {
                        unset($mustPresent[$indexMust]);
                    }
                }
                self::applyDynamicFilter($mustPresent, (object)$search->params_array['input_form'], ['user_attr' => 'user_id']);
            }

            // Re-format date filter on relative date
            $filterSearch = $search->params_array['filter'];
            $search->getDateRangeFilter($filterSearch);

            if (isset($filterSearch['filtergte']['time'])) {
                $mustPresent[] = ['range' => ['time' => ['gte' => $filterSearch['filtergte']['time'] * 1000]]];
            }

            if (isset($filterSearch['filterlte']['time'])) {
                $mustPresent[] = ['range' => ['time' => ['lte' => $filterSearch['filterlte']['time'] * 1000]]];
            }

            // Make sure it's not empty
            if (isset($mustPresent) && !empty($mustPresent)) {
                $search->params_array['sparams']['body']['query']['bool']['must'] = array_values($mustPresent);
            } else {
                $search->params_array['sparams']['body']['query']['bool']['must'] = [];
            }

            if ($search->user_id > 0) {
                $user = erLhcoreClassModelUser::fetch($search->user_id);
                self::getDepartmentLimitation(['user' => $user, 'sparams' => & $search->params_array['sparams'], 'check_list_permissions' => true, 'check_list_scope' => 'chats']);
            }

            $total = erLhcoreClassModelESChat::getCount($search->params_array['sparams'], array('date_index' => $dateFilter));

            $pages = new lhPaginator();
            $startTime = microtime();
            $params['total_records'] = $pages->items_total = $total;
            erLhcoreClassViewResque::logSlowView($startTime, microtime(), $search);

            $pages->translationContext = 'chat/pendingchats';
            $pages->serverURL = erLhcoreClassDesign::baseurl('views/loadview') . '/' . $search->id;
            $pages->paginate();
            $tpl->set('pages', $pages);

            $sparams = $search->params_array['sparams']['body'];

            if (isset($sparams['highlight']['fields']['msg_operator'])) {
                $sparams['highlight']['fields']['msg_operator'] = new stdClass();
                $sparams['highlight']['fields']['msg_visitor'] = new stdClass();
                $sparams['highlight']['fields']['msg_system'] = new stdClass();
                $sparams['highlight']['fields']['msg_bot'] = new stdClass();
            }

            $items = erLhcoreClassModelESChat::getList(array(
                'offset' => $pages->low,
                'limit' => $pages->items_per_page,
                'body' => array_merge(array(
                    'sort' => $search->params_array['sort']
                ), $sparams)
            ),
                array('date_index' => $dateFilter));

            $chatIds = array();
            foreach ($items as $prevChat) {
                $chatIds[$prevChat->chat_id] = array();
            }
            erLhcoreClassChatArcive::setArchiveAttribute($chatIds);

            $iconsAdditional = erLhAbstractModelChatColumn::getList(array('ignore_fields' => array('position','conditions','column_identifier','enabled'), 'sort' => false, 'filter' => array('icon_mode' => 1, 'enabled' => 1, 'chat_enabled' => 1)));
            erLhcoreClassChat::prefillGetAttributes($items, array(), array(), array('additional_columns' => $iconsAdditional, 'do_not_clean' => true));

            $tpl->set('icons_additional',$iconsAdditional);
            $tpl->set('itemsArchive', $chatIds);
            $tpl->set('items', $items);
            $tpl->set('list_mode', $params['uparams']['mode'] == 'list');
            $tpl->set('filter_search', $filterSearch);

            // Update view data, so background worker do nothing
            $search->total_records = (int)$params['total_records'];
            $search->updated_at = time();
            $search->requested_at = time();
            $search->updateThis(['update' => ['total_records', 'updated_at', 'requested_at']]);
            $params['content'] = $tpl->fetch();

            return array('status' => erLhcoreClassChatEventDispatcher::STOP_WORKFLOW);
        }

        if ($search->scope == 'esmail') {
            $tpl = erLhcoreClassTemplate::getInstance('lhviews/esmail.tpl.php');
            $tpl->set('search', $search);

            $dateFilter = [];

            if ($search->days > 0) {
                $dateFilter['gte'] = time() - $search->days * 24 * 3600;
            }

            if (isset($search->params_array['sparams']['body']['query']['bool']['must'])) {
                $mustPresent = $search->params_array['sparams']['body']['query']['bool']['must'];
                foreach ($mustPresent as $indexMust => $mustItem) {
                    if (isset($mustItem['terms']['dep_id']) || isset($mustItem['terms']['conv_user_id']) || isset($mustItem['range']['time'])) {
                        unset($mustPresent[$indexMust]);
                    }
                }

                self::applyDynamicFilter($mustPresent, (object)$search->params_array['input_form'], ['user_attr' => 'conv_user_id']);
            }

            // Re-format date filter on relative date
            $filterSearch = $search->params_array['filter'];
            $search->getDateRangeFilter($filterSearch);

            if (isset($filterSearch['filtergte']['time'])) {
                $mustPresent[] = ['range' => ['time' => ['gte' => $filterSearch['filtergte']['time'] * 1000]]];
            }

            if (isset($filterSearch['filterlte']['time'])) {
                $mustPresent[] = ['range' => ['time' => ['lte' => $filterSearch['filterlte']['time'] * 1000]]];
            }

            if (isset($mustPresent) && !empty($mustPresent)) {
                $search->params_array['sparams']['body']['query']['bool']['must'] = array_values($mustPresent);
            } else {
                $search->params_array['sparams']['body']['query']['bool']['must'] = [];
            }

            if ($search->user_id > 0) {
                $user = erLhcoreClassModelUser::fetch($search->user_id);
                self::getDepartmentLimitation(['user' => $user, 'sparams' => & $search->params_array['sparams'], 'check_list_permissions' => true, 'check_list_scope' => 'mails']);
            }

            $total = erLhcoreClassModelESMail::getCount($search->params_array['sparams'], array('date_index' => $dateFilter));

            $pages = new lhPaginator();
            $startTime = microtime();
            $params['total_records'] = $pages->items_total = $total;
            erLhcoreClassViewResque::logSlowView($startTime, microtime(), $search);

            $pages->translationContext = 'chat/pendingchats';
            $pages->serverURL = erLhcoreClassDesign::baseurl('views/loadview') . '/' . $search->id;
            $pages->paginate();
            $tpl->set('pages', $pages);

            $sparams = $search->params_array['sparams']['body'];

            if (isset($sparams['highlight']['fields']['subject'])) {
                $sparams['highlight']['fields']['subject'] = new stdClass();
                $sparams['highlight']['fields']['alt_body'] = new stdClass();
            }

            $items = erLhcoreClassModelESMail::getList(array(
                'offset' => $pages->low,
                'limit' => $pages->items_per_page,
                'body' => array_merge(array(
                    'sort' => $search->params_array['sort']
                ), $sparams)
            ),
                array('date_index' => $dateFilter));

            $previousConversation = null;
            foreach ($items as $prevChat) {
                if (is_object($previousConversation) && $previousConversation->conversation_id == $prevChat->conversation_id) {
                    $previousConversation->has_many_messages = true;
                }
                $previousConversation = $prevChat;
            }

            $tpl->set('items', $items);
            $tpl->set('list_mode', $params['uparams']['mode'] == 'list');
            $tpl->set('filter_search', $filterSearch);

            // Update view data, so background worker do nothing
            $search->total_records = (int)$params['total_records'];
            $search->updated_at = time();
            $search->requested_at = time();
            $search->updateThis(['update' => ['total_records', 'updated_at', 'requested_at']]);
            $params['content'] = $tpl->fetch();

            return array('status' => erLhcoreClassChatEventDispatcher::STOP_WORKFLOW);
        }
    }

    public static function renderHighlight($fields, $maskParams = null, $separator = "\n➤", $prefix = "➤")
    {
        if ($maskParams !== null) {
            $maskedFragments = [];
            foreach ($fields as $fragment) {
                $plainFragment = str_replace(array('<em>', '</em>'), '', $fragment);
                $maskedPlain = \LiveHelperChat\Models\LHCAbstract\ChatMessagesGhosting::maskMessage($plainFragment, $maskParams);
                if ($maskedPlain !== $plainFragment) {
                    $markedFragment = str_replace(array('<em>', '</em>'), array('[mark]', '[/mark]'), $fragment);
                    $maskedMarked = \LiveHelperChat\Models\LHCAbstract\ChatMessagesGhosting::maskMessage($markedFragment, $maskParams);
                    $maskedFragments[] = (str_replace(array('[mark]', '[/mark]'), '', $maskedMarked) === $maskedPlain)
                        ? $maskedMarked
                        : $maskedPlain;
                } else {
                    $maskedFragments[] = str_replace(array('<em>', '</em>'), array('[mark]', '[/mark]'), $fragment);
                }
            }
            return $prefix . \LiveHelperChat\Models\LHCAbstract\ChatMessagesGhosting::maskHtml(erLhcoreClassBBCode::make_clickable(htmlspecialchars(implode($separator, $maskedFragments))));
        }

        return $prefix . erLhcoreClassBBCode::make_clickable(htmlspecialchars(str_replace(array('<em>', '</em>'), array('[mark]', '[/mark]'), implode($separator, $fields))));
    }

}