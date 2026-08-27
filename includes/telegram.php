<?php
class TelegramBot {
    private $token;
    private $baseApi;
    private $apiUrl = 'https://api.telegram.org/bot';

    public function __construct($token = '', $baseApi = null) {
        $this->token = $token;
        $this->baseApi = rtrim($baseApi ?: (defined('TELEGRAM_API_BASE') ? TELEGRAM_API_BASE : 'https://api.telegram.org'), '/');
        $this->apiUrl = $this->baseApi . '/bot' . $token . '/';
    }

    public function setToken($token) {
        $this->token = $token;
        $this->apiUrl = $this->baseApi . '/bot' . $token . '/';
    }

    public function getToken() {
        return $this->token;
    }

    private function httpRequest($url, $fields, $timeout = 10, $multipart = false) {
        if (function_exists('curl_init')) {
            $ch = curl_init();
            $opts = [
                CURLOPT_URL => $url,
                CURLOPT_POST => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => $timeout,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
                CURLOPT_USERAGENT => 'YokotoFS-BotPanel/1.0'
            ];
            if ($multipart) {
                $post = [];
                foreach ($fields as $k => $v) {
                    $post[$k] = is_file($v) ? new CURLFile($v) : $v;
                }
                $opts[CURLOPT_POSTFIELDS] = $post;
            } else {
                $query = http_build_query($fields);
                $opts[CURLOPT_POSTFIELDS] = $query;
            }
            curl_setopt_array($ch, $opts);
            $response = curl_exec($ch);
            if ($response !== false) {
                curl_close($ch);
                $decoded = json_decode($response, true);
                return $decoded ?: ['ok' => false, 'error' => 'Response tidak valid dari Telegram'];
            }
            $err = curl_error($ch);
            curl_close($ch);
            return ['ok' => false, 'error' => $err ?: 'Koneksi ke Telegram gagal'];
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\nUser-Agent: YokotoFS-BotPanel/1.0\r\n",
                'content' => http_build_query($fields),
                'timeout' => $timeout,
                'ignore_errors' => true
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
        ]);
        $response = @file_get_contents($url, false, $context);
        if ($response === false) {
            return ['ok' => false, 'error' => 'Koneksi ke Telegram gagal (curl/file_get_contents)'];
        }
        $decoded = json_decode($response, true);
        return $decoded ?: ['ok' => false, 'error' => 'Response tidak valid dari Telegram'];
    }

    private function request($method, $params = []) {
        $url = $this->apiUrl . $method;
        return $this->httpRequest($url, $params, 10, false);
    }

    private function requestMultipart($method, $params) {
        $url = $this->apiUrl . $method;
        return $this->httpRequest($url, $params, 15, true);
    }

    // === BOT INFO ===
    public function getMe() { return $this->request('getMe'); }
    public function getWebhookInfo() { return $this->request('getWebhookInfo'); }
    public function setWebhook($url) { return $this->request('setWebhook', ['url' => $url]); }
    public function deleteWebhook() { return $this->request('deleteWebhook'); }
    public function getUpdates($offset = null, $limit = 100) {
        $params = ['limit' => $limit];
        if ($offset) $params['offset'] = $offset;
        return $this->request('getUpdates', $params);
    }

    // === MESSAGES ===
    public function sendMessage($chatId, $text, $parseMode = '', $replyToMessageId = null, $replyMarkup = null) {
        $params = ['chat_id' => $chatId, 'text' => $text];
        if ($parseMode) $params['parse_mode'] = $parseMode;
        if ($replyToMessageId) $params['reply_to_message_id'] = $replyToMessageId;
        if ($replyMarkup) $params['reply_markup'] = json_encode($replyMarkup);
        return $this->request('sendMessage', $params);
    }

    public function forwardMessage($chatId, $fromChatId, $messageId) {
        return $this->request('forwardMessage', [
            'chat_id' => $chatId, 'from_chat_id' => $fromChatId, 'message_id' => $messageId
        ]);
    }

    public function copyMessage($chatId, $fromChatId, $messageId) {
        return $this->request('copyMessage', [
            'chat_id' => $chatId, 'from_chat_id' => $fromChatId, 'message_id' => $messageId
        ]);
    }

    public function editMessageText($chatId, $messageId, $text, $parseMode = '') {
        $params = ['chat_id' => $chatId, 'message_id' => $messageId, 'text' => $text];
        if ($parseMode) $params['parse_mode'] = $parseMode;
        return $this->request('editMessageText', $params);
    }

    public function editMessageCaption($chatId, $messageId, $caption) {
        return $this->request('editMessageCaption', [
            'chat_id' => $chatId, 'message_id' => $messageId, 'caption' => $caption
        ]);
    }

    public function editMessageReplyMarkup($chatId, $messageId, $replyMarkup = null) {
        $params = ['chat_id' => $chatId, 'message_id' => $messageId];
        if ($replyMarkup) $params['reply_markup'] = json_encode($replyMarkup);
        return $this->request('editMessageReplyMarkup', $params);
    }

    public function deleteMessage($chatId, $messageId) {
        return $this->request('deleteMessage', ['chat_id' => $chatId, 'message_id' => $messageId]);
    }

    public function deleteMessages($chatId, $messageIds) {
        return $this->request('deleteMessages', ['chat_id' => $chatId, 'message_ids' => json_encode($messageIds)]);
    }

    public function sendPhoto($chatId, $photo, $caption = '') {
        $params = ['chat_id' => $chatId, 'photo' => $photo];
        if ($caption) $params['caption'] = $caption;
        return $this->request('sendPhoto', $params);
    }

    public function sendPhotoFile($chatId, $filePath, $caption = '') {
        $params = ['chat_id' => $chatId, 'photo' => $filePath];
        if ($caption) $params['caption'] = $caption;
        return $this->requestMultipart('sendPhoto', $params);
    }

    public function sendDocument($chatId, $document, $caption = '') {
        $params = ['chat_id' => $chatId, 'document' => $document];
        if ($caption) $params['caption'] = $caption;
        return $this->request('sendDocument', $params);
    }

    public function sendDocumentFile($chatId, $filePath, $caption = '') {
        $params = ['chat_id' => $chatId, 'document' => $filePath];
        if ($caption) $params['caption'] = $caption;
        return $this->requestMultipart('sendDocument', $params);
    }

    public function sendAudio($chatId, $audio, $caption = '') {
        $params = ['chat_id' => $chatId, 'audio' => $audio];
        if ($caption) $params['caption'] = $caption;
        return $this->request('sendAudio', $params);
    }

    public function sendVoice($chatId, $voice, $caption = '') {
        $params = ['chat_id' => $chatId, 'voice' => $voice];
        if ($caption) $params['caption'] = $caption;
        return $this->request('sendVoice', $params);
    }

    public function sendVideo($chatId, $video, $caption = '') {
        $params = ['chat_id' => $chatId, 'video' => $video];
        if ($caption) $params['caption'] = $caption;
        return $this->request('sendVideo', $params);
    }

    public function sendVideoNote($chatId, $videoNote) {
        return $this->request('sendVideoNote', ['chat_id' => $chatId, 'video_note' => $videoNote]);
    }

    public function sendAnimation($chatId, $animation, $caption = '') {
        $params = ['chat_id' => $chatId, 'animation' => $animation];
        if ($caption) $params['caption'] = $caption;
        return $this->request('sendAnimation', $params);
    }

    public function sendSticker($chatId, $sticker) {
        return $this->request('sendSticker', ['chat_id' => $chatId, 'sticker' => $sticker]);
    }

    public function sendVideoSticker($chatId, $sticker) {
        return $this->request('sendSticker', ['chat_id' => $chatId, 'sticker' => $sticker]);
    }

    public function sendLocation($chatId, $latitude, $longitude) {
        return $this->request('sendLocation', [
            'chat_id' => $chatId, 'latitude' => $latitude, 'longitude' => $longitude
        ]);
    }

    public function sendVenue($chatId, $lat, $lng, $title, $address) {
        return $this->request('sendVenue', [
            'chat_id' => $chatId, 'latitude' => $lat, 'longitude' => $lng,
            'title' => $title, 'address' => $address
        ]);
    }

    public function sendContact($chatId, $phoneNumber, $firstName, $lastName = '') {
        $params = ['chat_id' => $chatId, 'phone_number' => $phoneNumber, 'first_name' => $firstName];
        if ($lastName) $params['last_name'] = $lastName;
        return $this->request('sendContact', $params);
    }

    public function sendPoll($chatId, $question, $options, $isAnonymous = true) {
        return $this->request('sendPoll', [
            'chat_id' => $chatId, 'question' => $question,
            'options' => json_encode($options), 'is_anonymous' => $isAnonymous
        ]);
    }

    public function sendDice($chatId, $emoji = '🎲') {
        return $this->request('sendDice', ['chat_id' => $chatId, 'emoji' => $emoji]);
    }

    public function sendChatAction($chatId, $action = 'typing') {
        return $this->request('sendChatAction', ['chat_id' => $chatId, 'action' => $action]);
    }

    // === CHAT MANAGEMENT ===
    public function getChat($chatId) {
        return $this->request('getChat', ['chat_id' => $chatId]);
    }

    public function getChatAdministrators($chatId) {
        return $this->request('getChatAdministrators', ['chat_id' => $chatId]);
    }

    public function getChatMemberCount($chatId) {
        return $this->request('getChatMemberCount', ['chat_id' => $chatId]);
    }

    public function getChatMember($chatId, $userId) {
        return $this->request('getChatMember', ['chat_id' => $chatId, 'user_id' => $userId]);
    }

    public function setChatTitle($chatId, $title) {
        return $this->request('setChatTitle', ['chat_id' => $chatId, 'title' => $title]);
    }

    public function setChatDescription($chatId, $description = '') {
        return $this->request('setChatDescription', ['chat_id' => $chatId, 'description' => $description]);
    }

    public function setChatPhoto($chatId, $photo) {
        return $this->requestMultipart('setChatPhoto', ['chat_id' => $chatId, 'photo' => $photo]);
    }

    public function deleteChatPhoto($chatId) {
        return $this->request('deleteChatPhoto', ['chat_id' => $chatId]);
    }

    public function setChatStickerSet($chatId, $stickerSetName) {
        return $this->request('setChatStickerSet', ['chat_id' => $chatId, 'sticker_set_name' => $stickerSetName]);
    }

    public function deleteChatStickerSet($chatId) {
        return $this->request('deleteChatStickerSet', ['chat_id' => $chatId]);
    }

    public function pinChatMessage($chatId, $messageId, $disableNotification = false) {
        return $this->request('pinChatMessage', [
            'chat_id' => $chatId, 'message_id' => $messageId, 'disable_notification' => $disableNotification
        ]);
    }

    public function unpinChatMessage($chatId, $messageId = null) {
        $params = ['chat_id' => $chatId];
        if ($messageId) $params['message_id'] = $messageId;
        return $this->request('unpinChatMessage', $params);
    }

    public function unpinAllChatMessages($chatId) {
        return $this->request('unpinAllChatMessages', ['chat_id' => $chatId]);
    }

    public function leaveChat($chatId) {
        return $this->request('leaveChat', ['chat_id' => $chatId]);
    }

    public function closeForumTopic($chatId, $messageThreadId) {
        return $this->request('closeForumTopic', ['chat_id' => $chatId, 'message_thread_id' => $messageThreadId]);
    }

    public function reopenForumTopic($chatId, $messageThreadId) {
        return $this->request('reopenForumTopic', ['chat_id' => $chatId, 'message_thread_id' => $messageThreadId]);
    }

    public function editForumTopic($chatId, $messageThreadId, $name, $iconColor = null) {
        $params = ['chat_id' => $chatId, 'message_thread_id' => $messageThreadId, 'name' => $name];
        if ($iconColor) $params['icon_color'] = $iconColor;
        return $this->request('editForumTopic', $params);
    }

    public function closeAllForumTopics($chatId) {
        return $this->request('closeAllForumTopics', ['chat_id' => $chatId]);
    }

    public function reopenAllForumTopics($chatId) {
        return $this->request('reopenAllForumTopics', ['chat_id' => $chatId]);
    }

    public function deleteForumTopic($chatId, $messageThreadId) {
        return $this->request('deleteForumTopic', ['chat_id' => $chatId, 'message_thread_id' => $messageThreadId]);
    }

    public function createForumTopic($chatId, $name, $iconColor = null) {
        $params = ['chat_id' => $chatId, 'name' => $name];
        if ($iconColor) $params['icon_color'] = $iconColor;
        return $this->request('createForumTopic', $params);
    }

    // === MEMBERS ===
    public function banChatMember($chatId, $userId, $untilDate = null) {
        $params = ['chat_id' => $chatId, 'user_id' => $userId];
        if ($untilDate) $params['until_date'] = $untilDate;
        return $this->request('banChatMember', $params);
    }

    public function unbanChatMember($chatId, $userId, $onlyIfBanned = false) {
        return $this->request('unbanChatMember', [
            'chat_id' => $chatId, 'user_id' => $userId, 'only_if_banned' => $onlyIfBanned
        ]);
    }

    public function restrictChatMember($chatId, $userId, $permissions) {
        return $this->request('restrictChatMember', [
            'chat_id' => $chatId, 'user_id' => $userId,
            'permissions' => json_encode($permissions)
        ]);
    }

    public function promoteChatMember($chatId, $userId, $rights = []) {
        $params = ['chat_id' => $chatId, 'user_id' => $userId];
        foreach ($rights as $key => $val) $params[$key] = $val;
        return $this->request('promoteChatMember', $params);
    }

    public function setChatAdministratorCustomTitle($chatId, $userId, $customTitle) {
        return $this->request('setChatAdministratorCustomTitle', [
            'chat_id' => $chatId, 'user_id' => $userId, 'custom_title' => $customTitle
        ]);
    }

    public function banChatSenderChat($chatId, $senderChatId) {
        return $this->request('banChatSenderChat', ['chat_id' => $chatId, 'sender_chat_id' => $senderChatId]);
    }

    public function unbanChatSenderChat($chatId, $senderChatId) {
        return $this->request('unbanChatSenderChat', ['chat_id' => $chatId, 'sender_chat_id' => $senderChatId]);
    }

    public function setChatPermissions($chatId, $permissions) {
        return $this->request('setChatPermissions', [
            'chat_id' => $chatId, 'permissions' => json_encode($permissions)
        ]);
    }

    public function approveChatJoinRequest($chatId, $userId) {
        return $this->request('approveChatJoinRequest', ['chat_id' => $chatId, 'user_id' => $userId]);
    }

    public function declineChatJoinRequest($chatId, $userId) {
        return $this->request('declineChatJoinRequest', ['chat_id' => $chatId, 'user_id' => $userId]);
    }

    public function getChatJoinRequests($chatId) {
        return $this->request('getChatJoinRequests', ['chat_id' => $chatId]);
    }

    // === GROUP/CHANNEL CREATION ===
    public function createGroup($title, $userIds) {
        return $this->request('createNewGroupChat', [
            'title' => $title, 'user_ids' => json_encode($userIds)
        ]);
    }

    public function createChannel($title, $description = '') {
        return $this->request('createNewChannelChat', [
            'title' => $title, 'description' => $description
        ]);
    }

    // === INLINE ===
    public function answerInlineQuery($inlineQueryId, $results) {
        return $this->request('answerInlineQuery', [
            'inline_query_id' => $inlineQueryId,
            'results' => json_encode($results)
        ]);
    }

    // === CALLBACK ===
    public function answerCallbackQuery($callbackQueryId, $text = '', $showAlert = false) {
        return $this->request('answerCallbackQuery', [
            'callback_query_id' => $callbackQueryId,
            'text' => $text, 'show_alert' => $showAlert
        ]);
    }

    // === BOT COMMANDS ===
    public function setMyCommands($commands) {
        return $this->request('setMyCommands', ['commands' => json_encode($commands)]);
    }

    public function getMyCommands() {
        return $this->request('getMyCommands');
    }

    public function deleteMyCommands($scope = null, $languageCode = null) {
        $params = [];
        if ($scope) $params['scope'] = json_encode($scope);
        if ($languageCode) $params['language_code'] = $languageCode;
        return $this->request('deleteMyCommands', $params);
    }

    public function setMyName($name, $languageCode = '') {
        $params = ['name' => $name];
        if ($languageCode) $params['language_code'] = $languageCode;
        return $this->request('setMyName', $params);
    }

    public function getMyName($languageCode = '') {
        $params = [];
        if ($languageCode) $params['language_code'] = $languageCode;
        return $this->request('getMyName', $params);
    }

    public function setMyDescription($description, $languageCode = '') {
        $params = ['description' => $description];
        if ($languageCode) $params['language_code'] = $languageCode;
        return $this->request('setMyDescription', $params);
    }

    public function getMyDescription($languageCode = '') {
        $params = [];
        if ($languageCode) $params['language_code'] = $languageCode;
        return $this->request('getMyDescription', $params);
    }

    public function setMyShortDescription($shortDescription, $languageCode = '') {
        $params = ['short_description' => $shortDescription];
        if ($languageCode) $params['language_code'] = $languageCode;
        return $this->request('setMyShortDescription', $params);
    }

    public function getMyShortDescription($languageCode = '') {
        $params = [];
        if ($languageCode) $params['language_code'] = $languageCode;
        return $this->request('getMyShortDescription', $params);
    }

    // === STICKERS ===
    public function getStickerSet($name) {
        return $this->request('getStickerSet', ['name' => $name]);
    }

    public function getCustomEmojiStickers($customEmojiIds) {
        return $this->request('getCustomEmojiStickers', ['custom_emoji_ids' => json_encode($customEmojiIds)]);
    }

    public function uploadStickerFile($userId, $sticker, $stickerFormat = 'static') {
        return $this->requestMultipart('uploadStickerFile', [
            'user_id' => $userId, 'sticker' => $sticker, 'sticker_format' => $stickerFormat
        ]);
    }

    public function createNewStickerSet($userId, $name, $title, $stickers) {
        return $this->requestMultipart('createNewStickerSet', [
            'user_id' => $userId, 'name' => $name, 'title' => $title,
            'stickers' => json_encode($stickers)
        ]);
    }

    public function addStickerToSet($userId, $name, $sticker) {
        return $this->requestMultipart('addStickerToSet', [
            'user_id' => $userId, 'name' => $name, 'sticker' => json_encode($sticker)
        ]);
    }

    public function setStickerPositionInSet($sticker, $position) {
        return $this->request('setStickerPositionInSet', ['sticker' => $sticker, 'position' => $position]);
    }

    public function deleteStickerFromSet($sticker) {
        return $this->request('deleteStickerFromSet', ['sticker' => $sticker]);
    }

    public function setStickerSetTitle($name, $title) {
        return $this->request('setStickerSetTitle', ['name' => $name, 'title' => $title]);
    }

    public function setStickerEmojiList($sticker, $emojiList) {
        return $this->request('setStickerEmojiList', ['sticker' => $sticker, 'emoji_list' => json_encode($emojiList)]);
    }

    public function setStickerKeywords($sticker, $keywords) {
        return $this->request('setStickerKeywords', ['sticker' => $sticker, 'keywords' => json_encode($keywords)]);
    }

    public function setStickerMaskPosition($sticker, $maskPosition) {
        return $this->request('setStickerMaskPosition', ['sticker' => $sticker, 'mask_position' => json_encode($maskPosition)]);
    }

    public function setStickerSetTitleThumbnail($name, $thumbnail) {
        return $this->requestMultipart('setStickerSetTitleThumbnail', ['name' => $name, 'thumbnail' => $thumbnail]);
    }

    public function setCustomEmojiStickerSetThumbnail($name, $customEmojiId) {
        return $this->request('setCustomEmojiStickerSetThumbnail', [
            'name' => $name, 'custom_emoji_id' => $customEmojiId
        ]);
    }

    public function deleteStickerSet($name) {
        return $this->request('deleteStickerSet', ['name' => $name]);
    }

    // === PAYMENTS ===
    public function sendInvoice($chatId, $title, $description, $payload, $providerToken, $currency, $prices) {
        return $this->request('sendInvoice', [
            'chat_id' => $chatId, 'title' => $title, 'description' => $description,
            'payload' => $payload, 'provider_token' => $providerToken,
            'currency' => $currency, 'prices' => json_encode($prices)
        ]);
    }

    public function answerShippingQuery($shippingQueryId, $ok, $shippingOptions = []) {
        return $this->request('answerShippingQuery', [
            'shipping_query_id' => $shippingQueryId, 'ok' => $ok,
            'shipping_options' => json_encode($shippingOptions)
        ]);
    }

    public function answerPreCheckoutQuery($preCheckoutQueryId, $ok, $errorMessage = '') {
        return $this->request('answerPreCheckoutQuery', [
            'pre_checkout_query_id' => $preCheckoutQueryId, 'ok' => $ok,
            'error_message' => $errorMessage
        ]);
    }

    // === GAMES ===
    public function sendGame($chatId, $gameShortName) {
        return $this->request('sendGame', ['chat_id' => $chatId, 'game_short_name' => $gameShortName]);
    }

    public function setGameScore($userId, $score, $chatId = null, $messageId = null, $inlineMessageId = null, $force = false, $disableEditMessage = false) {
        $params = ['user_id' => $userId, 'score' => $score, 'force' => $force, 'disable_edit_message' => $disableEditMessage];
        if ($chatId) $params['chat_id'] = $chatId;
        if ($messageId) $params['message_id'] = $messageId;
        if ($inlineMessageId) $params['inline_message_id'] = $inlineMessageId;
        return $this->request('setGameScore', $params);
    }

    public function getGameHighScores($userId, $chatId = null, $messageId = null, $inlineMessageId = null) {
        $params = ['user_id' => $userId];
        if ($chatId) $params['chat_id'] = $chatId;
        if ($messageId) $params['message_id'] = $messageId;
        if ($inlineMessageId) $params['inline_message_id'] = $inlineMessageId;
        return $this->request('getGameHighScores', $params);
    }

    // === PASSPORT ===
    public function setPassportDataErrors($userId, $errors) {
        return $this->request('setPassportDataErrors', [
            'user_id' => $userId, 'errors' => json_encode($errors)
        ]);
    }

    // === WEBHOOK ===
    public function getUpdatesWithAllowedUpdates($offset = null, $limit = 100) {
        $params = ['limit' => $limit, 'allowed_updates' => json_encode([
            'message', 'edited_message', 'channel_post', 'edited_channel_post',
            'inline_query', 'chosen_inline_result', 'callback_query',
            'shipping_query', 'pre_checkout_query', 'poll', 'poll_answer',
            'my_chat_member', 'chat_member', 'chat_join_request'
        ])];
        if ($offset) $params['offset'] = $offset;
        return $this->request('getUpdates', $params);
    }

    public function setWebhookWithParams($url, $certificate = null, $maxConnections = 40, $allowedUpdates = []) {
        $params = ['url' => $url, 'max_connections' => $maxConnections];
        if (!empty($allowedUpdates)) $params['allowed_updates'] = json_encode($allowedUpdates);
        if ($certificate) $params['certificate'] = $certificate;
        return $this->request('setWebhook', $params);
    }

    // === UTILS ===
    public function testConnection() {
        $result = $this->getMe();
        return isset($result['ok']) && $result['ok'] === true;
    }

    public function getProfilePhotos($userId, $offset = 0, $limit = 1) {
        return $this->request('getUserProfilePhotos', [
            'user_id' => $userId, 'offset' => $offset, 'limit' => $limit
        ]);
    }

    public function getFile($fileId) {
        return $this->request('getFile', ['file_id' => $fileId]);
    }

    public function getFileUrl($filePath) {
        return 'https://api.telegram.org/file/bot' . $this->token . '/' . $filePath;
    }

    public function exportChatInviteLink($chatId) {
        return $this->request('exportChatInviteLink', ['chat_id' => $chatId]);
    }

    public function createChatInviteLink($chatId, $name = '', $expireDate = null, $memberLimit = null) {
        $params = ['chat_id' => $chatId];
        if ($name) $params['name'] = $name;
        if ($expireDate) $params['expire_date'] = $expireDate;
        if ($memberLimit) $params['member_limit'] = $memberLimit;
        return $this->request('createChatInviteLink', $params);
    }

    public function editChatInviteLink($chatId, $inviteLink, $name = '', $expireDate = null, $memberLimit = null) {
        $params = ['chat_id' => $chatId, 'invite_link' => $inviteLink];
        if ($name) $params['name'] = $name;
        if ($expireDate) $params['expire_date'] = $expireDate;
        if ($memberLimit) $params['member_limit'] = $memberLimit;
        return $this->request('editChatInviteLink', $params);
    }

    public function revokeChatInviteLink($chatId, $inviteLink) {
        return $this->request('revokeChatInviteLink', ['chat_id' => $chatId, 'invite_link' => $inviteLink]);
    }

    public function setChatInviteLink($chatId, $inviteLink) {
        return $this->request('setChatInviteLink', ['chat_id' => $chatId, 'invite_link' => $inviteLink]);
    }

    public function createChatSubscriptionInviteLink($chatId, $name, $subscriptionPeriod, $subscriptionPrice) {
        return $this->request('createChatSubscriptionInviteLink', [
            'chat_id' => $chatId, 'name' => $name,
            'subscription_period' => $subscriptionPeriod, 'subscription_price' => $subscriptionPrice
        ]);
    }

    public function editChatSubscriptionInviteLink($chatId, $inviteLink, $name) {
        return $this->request('editChatSubscriptionInviteLink', [
            'chat_id' => $chatId, 'invite_link' => $inviteLink, 'name' => $name
        ]);
    }

    public function setChatMenuButton($chatId, $menuButton) {
        return $this->request('setChatMenuButton', ['chat_id' => $chatId, 'menu_button' => json_encode($menuButton)]);
    }

    public function getChatMenuButton($chatId) {
        return $this->request('getChatMenuButton', ['chat_id' => $chatId]);
    }

    public function setMyDefaultAdministratorRights($rights, $forChannels = false) {
        return $this->request('setMyDefaultAdministratorRights', [
            'rights' => json_encode($rights), 'for_channels' => $forChannels
        ]);
    }

    public function getMyDefaultAdministratorRights($forChannels = false) {
        return $this->request('getMyDefaultAdministratorRights', ['for_channels' => $forChannels]);
    }

    public function getUserChatBoosts($chatId, $userId) {
        return $this->request('getUserChatBoosts', ['chat_id' => $chatId, 'user_id' => $userId]);
    }

    public function getBusinessConnection($businessConnectionId) {
        return $this->request('getBusinessConnection', ['business_connection_id' => $businessConnectionId]);
    }

    public function replaceStickerInSet($userId, $name, $oldSticker, $sticker) {
        return $this->requestMultipart('replaceStickerInSet', [
            'user_id' => $userId, 'name' => $name,
            'old_sticker' => $oldSticker, 'sticker' => json_encode($sticker)
        ]);
    }

    // === REACTIONS ===
    public function setMessageReaction($chatId, $messageId, $reaction = null) {
        $params = ['chat_id' => $chatId, 'message_id' => $messageId];
        if ($reaction) $params['reaction'] = json_encode($reaction);
        return $this->request('setMessageReaction', $params);
    }

    public function getForumTopicIconStickers() {
        return $this->request('getForumTopicIconStickers');
    }

    // === STORY ===
    public function postStory($activePeriod, $content, $caption = '', $parseMode = '', $areas = null) {
        $params = ['active_period' => $activePeriod, 'content' => $content];
        if ($caption) $params['caption'] = $caption;
        if ($parseMode) $params['parse_mode'] = $parseMode;
        if ($areas) $params['areas'] = json_encode($areas);
        return $this->request('postStory', $params);
    }

    // === READ/WRITE ===
    public function readAllChatHistory($chatId) {
        return $this->request('readAllChatHistory', ['chat_id' => $chatId]);
    }

    public function setChatDiscussionGroup($chatId, $discussionChatId) {
        return $this->request('setChatDiscussionGroup', [
            'chat_id' => $chatId, 'discussion_chat_id' => $discussionChatId
        ]);
    }

    public function setChatLocation($chatId, $latitude, $longitude, $address) {
        return $this->request('setChatLocation', [
            'chat_id' => $chatId, 'latitude' => $latitude,
            'longitude' => $longitude, 'address' => $address
        ]);
    }

    public function setChatPhotoCustom($chatId, $photo) {
        return $this->requestMultipart('setChatPhoto', ['chat_id' => $chatId, 'photo' => $photo]);
    }

    // === BOOST ===
    public function createChatBoost($chatId, $boosts) {
        return $this->request('createChatBoost', ['chat_id' => $chatId, 'boosts' => $boosts]);
    }

    public function getAvailableChatBoosts() {
        return $this->request('getAvailableChatBoosts');
    }

    public function revokeChatBoost($chatId, $boostId) {
        return $this->request('revokeChatBoost', ['chat_id' => $chatId, 'boost_id' => $boostId]);
    }

    public function getChatBoosts($chatId) {
        return $this->request('getChatBoosts', ['chat_id' => $chatId]);
    }

    // === TRANSACTIONS ===
    public function getStarTransactions($offset = null, $limit = null) {
        $params = [];
        if ($offset) $params['offset'] = $offset;
        if ($limit) $params['limit'] = $limit;
        return $this->request('getStarTransactions', $params);
    }

    public function refundStarPayment($userId, $telegramPaymentChargeId) {
        return $this->request('refundStarPayment', [
            'user_id' => $userId, 'telegram_payment_charge_id' => $telegramPaymentChargeId
        ]);
    }

    public function editUserStarSubscription($userId, $telegramPaymentChargeId, $isCanceled) {
        return $this->request('editUserStarSubscription', [
            'user_id' => $userId, 'telegram_payment_charge_id' => $telegramPaymentChargeId, 'is_canceled' => $isCanceled
        ]);
    }
}
