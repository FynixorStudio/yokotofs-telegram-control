<?php
require_once 'config.php';
require_once 'includes/telegram.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    jsonResponse(['ok' => false, 'error' => 'Not authenticated'], 401);
}

$page = $_GET['page'] ?? '';
$action = $_GET['action'] ?? '';
$data = getRequestData();

$activeBot = getActiveBot();
if (!$activeBot && $page !== 'bots') {
    jsonResponse(['ok' => false, 'error' => 'No bot configured']);
}

$bot = new TelegramBot($activeBot);

try {
    switch ($page) {
        case 'bots':
            handleBots($action, $data);
            break;
        case 'bot-info':
            handleBotInfo($action, $data, $bot);
            break;
        case 'bot-settings':
            handleBotSettings($action, $data, $bot);
            break;
        case 'commands':
            handleCommands($action, $data, $bot);
            break;
        case 'webhook':
            handleWebhook($action, $data, $bot);
            break;
        case 'send':
            handleSend($action, $data, $bot);
            break;
        case 'media':
            handleMedia($action, $data, $bot);
            break;
        case 'polls':
            handlePolls($action, $data, $bot);
            break;
        case 'reactions':
            handleReactions($action, $data, $bot);
            break;
        case 'groups':
            handleGroups($action, $data, $bot);
            break;
        case 'channels':
            handleChannels($action, $data, $bot);
            break;
        case 'members':
            handleMembers($action, $data, $bot);
            break;
        case 'invites':
            handleInvites($action, $data, $bot);
            break;
        case 'stickers':
            handleStickers($action, $data, $bot);
            break;
        case 'forum':
            handleForum($action, $data, $bot);
            break;
        case 'payments':
            handlePayments($action, $data, $bot);
            break;
        case 'games':
            handleGames($action, $data, $bot);
            break;
        case 'chat':
            handleChat($action, $data, $bot);
            break;
        case 'user-info':
            handleUserInfo($action, $data, $bot);
            break;
        case 'users':
            requireAdmin();
            handleUsers($action, $data);
            break;
        case 'logs':
            handleLogs($action, $data);
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown page']);
    }
} catch (Exception $e) {
    jsonResponse(['ok' => false, 'error' => $e->getMessage()]);
}

function handleBots($action, $data) {
    switch ($action) {
        case 'list':
            $bots = getAllBots();
            $safe = [];
            foreach ($bots as $token => $entry) {
                $entry = publicBotEntry($entry);
                if (isset($entry['id'])) $safe[$entry['id']] = $entry;
            }
            $activeEntry = activeBotEntry();
            jsonResponse([
                'ok' => true,
                'bots' => $safe,
                'active' => $activeEntry['id'] ?? ''
            ]);
            break;
        case 'add':
            $token = trim($data['token'] ?? '');
            if (empty($token)) jsonResponse(['ok' => false, 'error' => 'Token tidak boleh kosong']);
            $tempBot = new TelegramBot($token);
            $me = $tempBot->getMe();
            if (!isset($me['ok']) || !$me['ok']) {
                jsonResponse(['ok' => false, 'error' => $me['description'] ?? $me['error'] ?? 'Token tidak valid. Cek token dari @BotFather.']);
            }
            $botData = $me['result'];
            $avatarFileId = null;
            try {
                $photos = $tempBot->getProfilePhotos($botData['id'], 0, 1);
                if (isset($photos['ok']) && $photos['ok'] && !empty($photos['result']['photos'])) {
                    $sizes = $photos['result']['photos'][0];
                    $fileId = end($sizes)['file_id'];
                    $file = $tempBot->getFile($fileId);
                    if (isset($file['ok']) && $file['ok']) {
                        $avatarFileId = $fileId;
                        $path = $file['result']['file_path'] ?? '';
                        if ($path) {
                            $img = fetchUrl($tempBot->getFileUrl($path));
                            if ($img !== null) {
                                @file_put_contents(AVATAR_PATH . $botData['id'] . '.jpg', $img, LOCK_EX);
                            }
                        }
                    }
                }
            } catch (Exception $e) {}
            $botEntry = [
                'token' => $token,
                'name' => '@' . $botData['username'],
                'display_name' => $botData['first_name'] . (isset($botData['last_name']) ? ' ' . $botData['last_name'] : ''),
                'id' => $botData['id'],
                'username' => $botData['username'],
                'first_name' => $botData['first_name'],
                'last_name' => $botData['last_name'] ?? '',
                'can_join_groups' => $botData['can_join_groups'] ?? false,
                'can_read_all_group_messages' => $botData['can_read_all_group_messages'] ?? false,
                'supports_inline_queries' => $botData['supports_inline_queries'] ?? false,
                'avatar_file_id' => $avatarFileId,
                'added' => date('Y-m-d H:i:s')
            ];
            $bots = getAllBots();
            $bots[$token] = $botEntry;
            saveJson(getUserBotsFile(), $bots);
            logActivity('bot_added', '@' . $botData['username'] . ' (ID: ' . $botData['id'] . ')');
            jsonResponse(['ok' => true, 'name' => '@' . $botData['username'], 'bot_info' => publicBotEntry($botEntry)]);
            break;
        case 'select':
            $id = $data['id'] ?? '';
            $entry = botById($id);
            if (!$entry) jsonResponse(['ok' => false, 'error' => 'Bot tidak ditemukan']);
            setActiveBot($entry['token']);
            logActivity('bot_selected', '@' . ($entry['username'] ?? '') . ' (ID: ' . $id . ')');
            jsonResponse(['ok' => true]);
            break;
        case 'delete':
            $id = $data['id'] ?? '';
            $entry = botById($id);
            if (!$entry) jsonResponse(['ok' => false, 'error' => 'Bot tidak ditemukan']);
            $token = $entry['token'];
            deleteBot($token);
            @unlink(AVATAR_PATH . $id . '.jpg');
            logActivity('bot_deleted', '@' . ($entry['username'] ?? '') . ' (ID: ' . $id . ')');
            jsonResponse(['ok' => true]);
            break;
        case 'avatar':
            $id = $data['id'] ?? ($_GET['id'] ?? '');
            $avatar = getBotAvatar($id);
            if (!$avatar) jsonResponse(['ok' => false, 'error' => 'Avatar tidak tersedia'], 404);
            header('Content-Type: ' . $avatar['mime']);
            header('Cache-Control: public, max-age=86400');
            header('X-Robots-Tag: noindex');
            echo $avatar['data'];
            exit;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleBotInfo($action, $data, $bot) {
    switch ($action) {
        case 'get':
            $me = $bot->getMe();
            $desc = $bot->getMyDescription();
            $shortDesc = $bot->getMyShortDescription();
            $webhook = $bot->getWebhookInfo();
            jsonResponse([
                'ok' => true,
                'me' => $me['result'] ?? null,
                'description' => $desc['result'] ?? '',
                'short_description' => $shortDesc['result'] ?? '',
                'webhook' => $webhook['result'] ?? null
            ]);
            break;
        case 'profile_photos':
            $photos = $bot->getProfilePhotos($data['user_id'], $data['offset'] ?? 0, $data['limit'] ?? 5);
            jsonResponse($photos);
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleBotSettings($action, $data, $bot) {
    switch ($action) {
        case 'set_name':
            $r = $bot->setMyName($data['name'] ?? '');
            logActivity('bot_name_changed', $data['name'] ?? '');
            jsonResponse($r);
            break;
        case 'get_name':
            jsonResponse($bot->getMyName($data['language'] ?? ''));
            break;
        case 'set_description':
            $r = $bot->setMyDescription($data['description'] ?? '');
            logActivity('bot_desc_changed', substr($data['description'] ?? '', 0, 50));
            jsonResponse($r);
            break;
        case 'get_description':
            jsonResponse($bot->getMyDescription($data['language'] ?? ''));
            break;
        case 'set_short_description':
            $r = $bot->setMyShortDescription($data['short_description'] ?? '');
            logActivity('bot_short_desc_changed');
            jsonResponse($r);
            break;
        case 'get_short_description':
            jsonResponse($bot->getMyShortDescription($data['language'] ?? ''));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleCommands($action, $data, $bot) {
    switch ($action) {
        case 'get':
            jsonResponse($bot->getMyCommands());
            break;
        case 'set':
            $r = $bot->setMyCommands($data['commands'] ?? []);
            logActivity('commands_set', count($data['commands'] ?? []) . ' commands');
            jsonResponse($r);
            break;
        case 'delete':
            jsonResponse($bot->deleteMyCommands($data['scope'] ?? null, $data['language'] ?? null));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleWebhook($action, $data, $bot) {
    switch ($action) {
        case 'get':
            jsonResponse($bot->getWebhookInfo());
            break;
        case 'set':
            $r = $bot->setWebhook($data['url'] ?? '');
            logActivity('webhook_set', $data['url'] ?? '');
            jsonResponse($r);
            break;
        case 'delete':
            $r = $bot->deleteWebhook();
            logActivity('webhook_deleted');
            jsonResponse($r);
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleSend($action, $data, $bot) {
    switch ($action) {
        case 'message':
            $r = $bot->sendMessage(
                $data['chat_id'], $data['text'],
                $data['parse_mode'] ?? '',
                $data['reply_to'] ?? null,
                $data['reply_markup'] ?? null
            );
            logActivity('message_sent', 'To: ' . $data['chat_id']);
            jsonResponse($r);
            break;
        case 'forward':
            jsonResponse($bot->forwardMessage($data['chat_id'], $data['from_chat_id'], $data['message_id']));
            break;
        case 'copy':
            jsonResponse($bot->copyMessage($data['chat_id'], $data['from_chat_id'], $data['message_id']));
            break;
        case 'edit':
            $r = $bot->editMessageText($data['chat_id'], $data['message_id'], $data['text'], $data['parse_mode'] ?? '');
            logActivity('message_edited', 'Chat: ' . $data['chat_id']);
            jsonResponse($r);
            break;
        case 'delete':
            $r = $bot->deleteMessage($data['chat_id'], $data['message_id']);
            logActivity('message_deleted', 'Chat: ' . $data['chat_id']);
            jsonResponse($r);
            break;
        case 'delete_multi':
            jsonResponse($bot->deleteMessages($data['chat_id'], $data['message_ids'] ?? []));
            break;
        case 'pin':
            jsonResponse($bot->pinChatMessage($data['chat_id'], $data['message_id'], $data['silent'] ?? false));
            break;
        case 'unpin':
            jsonResponse($bot->unpinChatMessage($data['chat_id'], $data['message_id'] ?? null));
            break;
        case 'unpin_all':
            jsonResponse($bot->unpinAllChatMessages($data['chat_id']));
            break;
        case 'action':
            jsonResponse($bot->sendChatAction($data['chat_id'], $data['action'] ?? 'typing'));
            break;
        case 'location':
            jsonResponse($bot->sendLocation($data['chat_id'], $data['latitude'], $data['longitude']));
            break;
        case 'venue':
            jsonResponse($bot->sendVenue($data['chat_id'], $data['latitude'], $data['longitude'], $data['title'], $data['address']));
            break;
        case 'contact':
            jsonResponse($bot->sendContact($data['chat_id'], $data['phone'], $data['first_name'], $data['last_name'] ?? ''));
            break;
        case 'dice':
            jsonResponse($bot->sendDice($data['chat_id'], $data['emoji'] ?? '🎲'));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleMedia($action, $data, $bot) {
    switch ($action) {
        case 'photo':
            jsonResponse($bot->sendPhoto($data['chat_id'], $data['photo'], $data['caption'] ?? ''));
            break;
        case 'document':
            jsonResponse($bot->sendDocument($data['chat_id'], $data['document'], $data['caption'] ?? ''));
            break;
        case 'audio':
            jsonResponse($bot->sendAudio($data['chat_id'], $data['audio'], $data['caption'] ?? ''));
            break;
        case 'voice':
            jsonResponse($bot->sendVoice($data['chat_id'], $data['voice'], $data['caption'] ?? ''));
            break;
        case 'video':
            jsonResponse($bot->sendVideo($data['chat_id'], $data['video'], $data['caption'] ?? ''));
            break;
        case 'video_note':
            jsonResponse($bot->sendVideoNote($data['chat_id'], $data['video_note']));
            break;
        case 'animation':
            jsonResponse($bot->sendAnimation($data['chat_id'], $data['animation'], $data['caption'] ?? ''));
            break;
        case 'sticker':
            jsonResponse($bot->sendSticker($data['chat_id'], $data['sticker']));
            break;
        case 'edit_caption':
            jsonResponse($bot->editMessageCaption($data['chat_id'], $data['message_id'], $data['caption']));
            break;
        case 'edit_markup':
            jsonResponse($bot->editMessageReplyMarkup($data['chat_id'], $data['message_id'], $data['reply_markup'] ?? null));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handlePolls($action, $data, $bot) {
    switch ($action) {
        case 'send_poll':
            jsonResponse($bot->sendPoll($data['chat_id'], $data['question'], $data['options'], $data['anonymous'] ?? true));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleReactions($action, $data, $bot) {
    switch ($action) {
        case 'set':
            jsonResponse($bot->setMessageReaction($data['chat_id'], $data['message_id'], $data['reaction'] ?? null));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleGroups($action, $data, $bot) {
    switch ($action) {
        case 'get_chat':
            jsonResponse($bot->getChat($data['chat_id']));
            break;
        case 'get_admins':
            jsonResponse($bot->getChatAdministrators($data['chat_id']));
            break;
        case 'get_member_count':
            jsonResponse($bot->getChatMemberCount($data['chat_id']));
            break;
        case 'set_title':
            $r = $bot->setChatTitle($data['chat_id'], $data['title']);
            logActivity('group_title_changed', $data['chat_id'] . ' -> ' . $data['title']);
            jsonResponse($r);
            break;
        case 'set_description':
            jsonResponse($bot->setChatDescription($data['chat_id'], $data['description'] ?? ''));
            break;
        case 'delete_photo':
            jsonResponse($bot->deleteChatPhoto($data['chat_id']));
            break;
        case 'set_sticker':
            jsonResponse($bot->setChatStickerSet($data['chat_id'], $data['sticker_set']));
            break;
        case 'delete_sticker':
            jsonResponse($bot->deleteChatStickerSet($data['chat_id']));
            break;
        case 'leave':
            $r = $bot->leaveChat($data['chat_id']);
            logActivity('left_chat', $data['chat_id']);
            jsonResponse($r);
            break;
        case 'create_group':
            $r = $bot->createGroup($data['title'], $data['user_ids'] ?? []);
            logActivity('group_created', $data['title']);
            jsonResponse($r);
            break;
        case 'set_permissions':
            jsonResponse($bot->setChatPermissions($data['chat_id'], $data['permissions']));
            break;
        case 'set_location':
            jsonResponse($bot->setChatLocation($data['chat_id'], $data['latitude'], $data['longitude'], $data['address']));
            break;
        case 'set_discussion':
            jsonResponse($bot->setChatDiscussionGroup($data['chat_id'], $data['discussion_chat_id']));
            break;
        case 'set_menu_button':
            jsonResponse($bot->setChatMenuButton($data['chat_id'], $data['menu_button']));
            break;
        case 'get_menu_button':
            jsonResponse($bot->getChatMenuButton($data['chat_id']));
            break;
        case 'read_history':
            jsonResponse($bot->readAllChatHistory($data['chat_id']));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleChannels($action, $data, $bot) {
    switch ($action) {
        case 'create':
            $r = $bot->createChannel($data['title'], $data['description'] ?? '');
            logActivity('channel_created', $data['title']);
            jsonResponse($r);
            break;
        case 'ban_sender':
            jsonResponse($bot->banChatSenderChat($data['chat_id'], $data['sender_chat_id']));
            break;
        case 'unban_sender':
            jsonResponse($bot->unbanChatSenderChat($data['chat_id'], $data['sender_chat_id']));
            break;
        default:
            handleGroups($action, $data, $bot);
    }
}

function handleMembers($action, $data, $bot) {
    switch ($action) {
        case 'get_member':
            jsonResponse($bot->getChatMember($data['chat_id'], $data['user_id']));
            break;
        case 'ban':
            $r = $bot->banChatMember($data['chat_id'], $data['user_id'], $data['until_date'] ?? null);
            logActivity('member_banned', $data['user_id'] . ' in ' . $data['chat_id']);
            jsonResponse($r);
            break;
        case 'unban':
            jsonResponse($bot->unbanChatMember($data['chat_id'], $data['user_id'], $data['only_if_banned'] ?? false));
            break;
        case 'restrict':
            jsonResponse($bot->restrictChatMember($data['chat_id'], $data['user_id'], $data['permissions']));
            break;
        case 'promote':
            jsonResponse($bot->promoteChatMember($data['chat_id'], $data['user_id'], $data['rights'] ?? []));
            break;
        case 'set_custom_title':
            jsonResponse($bot->setChatAdministratorCustomTitle($data['chat_id'], $data['user_id'], $data['custom_title']));
            break;
        case 'approve_join':
            jsonResponse($bot->approveChatJoinRequest($data['chat_id'], $data['user_id']));
            break;
        case 'decline_join':
            jsonResponse($bot->declineChatJoinRequest($data['chat_id'], $data['user_id']));
            break;
        case 'get_join_requests':
            jsonResponse($bot->getChatJoinRequests($data['chat_id']));
            break;
        case 'get_boosts':
            jsonResponse($bot->getUserChatBoosts($data['chat_id'], $data['user_id']));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleInvites($action, $data, $bot) {
    switch ($action) {
        case 'export':
            jsonResponse($bot->exportChatInviteLink($data['chat_id']));
            break;
        case 'create':
            jsonResponse($bot->createChatInviteLink($data['chat_id'], $data['name'] ?? '', $data['expire_date'] ?? null, $data['member_limit'] ?? null));
            break;
        case 'edit':
            jsonResponse($bot->editChatInviteLink($data['chat_id'], $data['invite_link'], $data['name'] ?? '', $data['expire_date'] ?? null, $data['member_limit'] ?? null));
            break;
        case 'revoke':
            jsonResponse($bot->revokeChatInviteLink($data['chat_id'], $data['invite_link']));
            break;
        case 'set':
            jsonResponse($bot->setChatInviteLink($data['chat_id'], $data['invite_link']));
            break;
        case 'create_subscription':
            jsonResponse($bot->createChatSubscriptionInviteLink($data['chat_id'], $data['name'], $data['period'], $data['price']));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleStickers($action, $data, $bot) {
    switch ($action) {
        case 'get_set':
            jsonResponse($bot->getStickerSet($data['name']));
            break;
        case 'get_emoji':
            jsonResponse($bot->getCustomEmojiStickers($data['emoji_ids']));
            break;
        case 'set_title':
            jsonResponse($bot->setStickerSetTitle($data['name'], $data['title']));
            break;
        case 'set_emoji_list':
            jsonResponse($bot->setStickerEmojiList($data['sticker'], $data['emoji_list']));
            break;
        case 'set_keywords':
            jsonResponse($bot->setStickerKeywords($data['sticker'], $data['keywords']));
            break;
        case 'set_position':
            jsonResponse($bot->setStickerPositionInSet($data['sticker'], $data['position']));
            break;
        case 'delete_sticker':
            jsonResponse($bot->deleteStickerFromSet($data['sticker']));
            break;
        case 'set_thumbnail':
            jsonResponse($bot->setStickerSetTitleThumbnail($data['name'], $data['thumbnail']));
            break;
        case 'set_custom_emoji_thumb':
            jsonResponse($bot->setCustomEmojiStickerSetThumbnail($data['name'], $data['custom_emoji_id']));
            break;
        case 'delete_set':
            jsonResponse($bot->deleteStickerSet($data['name']));
            break;
        case 'set_mask':
            jsonResponse($bot->setStickerMaskPosition($data['sticker'], $data['mask_position']));
            break;
        case 'replace':
            jsonResponse($bot->replaceStickerInSet($data['user_id'], $data['name'], $data['old_sticker'], $data['sticker']));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleForum($action, $data, $bot) {
    switch ($action) {
        case 'create':
            jsonResponse($bot->createForumTopic($data['chat_id'], $data['name'], $data['icon_color'] ?? null));
            break;
        case 'edit':
            jsonResponse($bot->editForumTopic($data['chat_id'], $data['thread_id'], $data['name'], $data['icon_color'] ?? null));
            break;
        case 'close':
            jsonResponse($bot->closeForumTopic($data['chat_id'], $data['thread_id']));
            break;
        case 'reopen':
            jsonResponse($bot->reopenForumTopic($data['chat_id'], $data['thread_id']));
            break;
        case 'close_all':
            jsonResponse($bot->closeAllForumTopics($data['chat_id']));
            break;
        case 'reopen_all':
            jsonResponse($bot->reopenAllForumTopics($data['chat_id']));
            break;
        case 'delete':
            jsonResponse($bot->deleteForumTopic($data['chat_id'], $data['thread_id']));
            break;
        case 'get_icons':
            jsonResponse($bot->getForumTopicIconStickers());
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handlePayments($action, $data, $bot) {
    switch ($action) {
        case 'send_invoice':
            jsonResponse($bot->sendInvoice($data['chat_id'], $data['title'], $data['description'], $data['payload'], $data['provider_token'], $data['currency'], $data['prices']));
            break;
        case 'answer_shipping':
            jsonResponse($bot->answerShippingQuery($data['shipping_query_id'], $data['ok'], $data['options'] ?? []));
            break;
        case 'answer_checkout':
            jsonResponse($bot->answerPreCheckoutQuery($data['pre_checkout_query_id'], $data['ok'], $data['error_message'] ?? ''));
            break;
        case 'star_transactions':
            jsonResponse($bot->getStarTransactions($data['offset'] ?? null, $data['limit'] ?? null));
            break;
        case 'refund':
            jsonResponse($bot->refundStarPayment($data['user_id'], $data['charge_id']));
            break;
        case 'edit_subscription':
            jsonResponse($bot->editUserStarSubscription($data['user_id'], $data['charge_id'], $data['is_canceled']));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleGames($action, $data, $bot) {
    switch ($action) {
        case 'send':
            jsonResponse($bot->sendGame($data['chat_id'], $data['game_short_name']));
            break;
        case 'set_score':
            jsonResponse($bot->setGameScore($data['user_id'], $data['score'], $data['chat_id'] ?? null, $data['message_id'] ?? null, $data['inline_message_id'] ?? null, $data['force'] ?? false, $data['disable_edit'] ?? false));
            break;
        case 'high_scores':
            jsonResponse($bot->getGameHighScores($data['user_id'], $data['chat_id'] ?? null, $data['message_id'] ?? null, $data['inline_message_id'] ?? null));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleChat($action, $data, $bot) {
    switch ($action) {
        case 'get_history':
            $lastOffset = getUpdateOffset();
            $offset = $lastOffset ? $lastOffset + 1 : 0;
            $updates = $bot->getUpdatesWithAllowedUpdates($offset, $data['limit'] ?? 100);
            $maxId = $lastOffset;
            if (isset($updates['ok']) && $updates['ok'] && !empty($updates['result'])) {
                foreach ($updates['result'] as $u) {
                    if (($u['update_id'] ?? 0) > $maxId) $maxId = $u['update_id'];
                }
                saveNextUpdates($updates['result']);
                if ($maxId > $lastOffset) setUpdateOffset($maxId);
            }
            $history = loadUpdatesStore();
            if (empty($history)) {
                if (isset($updates['ok']) && !$updates['ok']) jsonResponse($updates);
                jsonResponse(['ok' => true, 'result' => []]);
            }
            jsonResponse(['ok' => true, 'result' => array_slice($history, -1 * (int)($data['limit'] ?? 100))]);
            break;
        case 'answer_callback':
            jsonResponse($bot->answerCallbackQuery($data['callback_query_id'], $data['text'] ?? '', $data['show_alert'] ?? false));
            break;
        case 'get_profile_photos':
            jsonResponse($bot->getProfilePhotos($data['user_id'], $data['offset'] ?? 0, $data['limit'] ?? 5));
            break;
        case 'get_file':
            $file = $bot->getFile($data['file_id'] ?? '');
            jsonResponse($file);
            break;
        case 'file':
            $fileId = $data['file_id'] ?? ($_GET['file_id'] ?? '');
            if (empty($fileId)) jsonResponse(['ok' => false, 'error' => 'file_id kosong'], 400);
            $file = $bot->getFile($fileId);
            if (!isset($file['ok']) || !$file['ok'] || empty($file['result']['file_path'])) {
                jsonResponse(['ok' => false, 'error' => 'File tidak tersedia'], 404);
            }
            $bytes = fetchUrl($bot->getFileUrl($file['result']['file_path']));
            if ($bytes === null) jsonResponse(['ok' => false, 'error' => 'Gagal mengunduh file'], 502);
            $mime = $file['result']['mime_type'] ?? 'application/octet-stream';
            if (empty($mime)) $mime = 'application/octet-stream';
            header('Content-Type: ' . $mime);
            header('Cache-Control: public, max-age=3600');
            header('X-Robots-Tag: noindex');
            echo $bytes;
            exit;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleUserInfo($action, $data, $bot) {
    switch ($action) {
        case 'lookup':
            $me = $bot->getMe();
            jsonResponse(['ok' => true, 'bot' => $me['result'] ?? null]);
            break;
        case 'profile_photos':
            jsonResponse($bot->getProfilePhotos($data['user_id'], $data['offset'] ?? 0, $data['limit'] ?? 5));
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleUsers($action, $data) {
    $users = loadJson(USERS_FILE);
    if (!is_array($users)) $users = [];

    switch ($action) {
        case 'list':
            $safeUsers = array_map(function($u) {
                return [
                    'username' => $u['username'],
                    'role' => $u['role'] ?? 'user',
                    'created' => $u['created'] ?? '-'
                ];
            }, $users);
            jsonResponse(['ok' => true, 'users' => array_values($safeUsers)]);
            break;

        case 'add':
            $username = trim($data['username'] ?? '');
            $password = $data['password'] ?? '';
            $role = $data['role'] ?? 'user';

            if (empty($username) || empty($password)) {
                jsonResponse(['ok' => false, 'error' => 'Username dan password harus diisi']);
            }
            if (strlen($username) < 3) {
                jsonResponse(['ok' => false, 'error' => 'Username minimal 3 karakter']);
            }
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
                jsonResponse(['ok' => false, 'error' => 'Username hanya boleh huruf, angka, dan underscore']);
            }
            if (strlen($password) < 6) {
                jsonResponse(['ok' => false, 'error' => 'Password minimal 6 karakter']);
            }
            if (!in_array($role, ['admin', 'user'])) {
                jsonResponse(['ok' => false, 'error' => 'Role tidak valid']);
            }

            foreach ($users as $u) {
                if ($u['username'] === $username) {
                    jsonResponse(['ok' => false, 'error' => 'Username sudah digunakan']);
                }
            }

            $users[] = [
                'username' => $username,
                'password' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
                'role' => $role,
                'created' => date('Y-m-d H:i:s')
            ];
            saveJson(USERS_FILE, $users);
            logActivity('user_added', 'User: ' . $username . ' (role: ' . $role . ')');
            jsonResponse(['ok' => true]);
            break;

        case 'update':
            $username = $data['username'] ?? '';
            $role = $data['role'] ?? 'user';
            $password = $data['password'] ?? '';

            if (empty($username)) {
                jsonResponse(['ok' => false, 'error' => 'Username harus diisi']);
            }
            if (!in_array($role, ['admin', 'user'])) {
                jsonResponse(['ok' => false, 'error' => 'Role tidak valid']);
            }

            $found = false;
            foreach ($users as &$u) {
                if ($u['username'] === $username) {
                    $u['role'] = $role;
                    if (!empty($password)) {
                        if (strlen($password) < 6) {
                            jsonResponse(['ok' => false, 'error' => 'Password minimal 6 karakter']);
                        }
                        $u['password'] = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                    }
                    $found = true;
                    break;
                }
            }
            unset($u);

            if (!$found) {
                jsonResponse(['ok' => false, 'error' => 'User tidak ditemukan']);
            }

            saveJson(USERS_FILE, $users);
            logActivity('user_updated', 'User: ' . $username);
            jsonResponse(['ok' => true]);
            break;

        case 'delete':
            $username = $data['username'] ?? '';
            if (empty($username)) {
                jsonResponse(['ok' => false, 'error' => 'Username harus diisi']);
            }
            if ($username === $_SESSION['username']) {
                jsonResponse(['ok' => false, 'error' => 'Tidak bisa menghapus akun sendiri']);
            }

            $found = false;
            foreach ($users as $i => $u) {
                if ($u['username'] === $username) {
                    unset($users[$i]);
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                jsonResponse(['ok' => false, 'error' => 'User tidak ditemukan']);
            }

            $users = array_values($users);
            saveJson(USERS_FILE, $users);
            logActivity('user_deleted', 'User: ' . $username);
            jsonResponse(['ok' => true]);
            break;

        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}

function handleLogs($action, $data) {
    switch ($action) {
        case 'clear':
            saveJson(getUserLogsFile(), []);
            jsonResponse(['ok' => true]);
            break;
        default:
            jsonResponse(['ok' => false, 'error' => 'Unknown action']);
    }
}
