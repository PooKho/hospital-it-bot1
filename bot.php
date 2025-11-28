<?php
$access_token = "YOUR_CHANNEL_ACCESS_TOKEN";
$admin_line_id = "YOUR_ADMIN_LINE_ID"; // ใส่ LINE UserID แอดมิน

$content = file_get_contents('php://input');
$events = json_decode($content, true);

if (!isset($events['events'])) {
    echo "No events";
    exit;
}

foreach ($events['events'] as $event) {

    if ($event['type'] != 'message') continue;

    $replyToken = $event['replyToken'];
    $userText = $event['message']['text'];

    $reply = getReply($userText, $admin_line_id);

    replyMessage($access_token, $replyToken, $reply);
}

function getReply($text, $admin_line_id)
{

    $faq = [
        "คอมเปิดไม่ติด" => "ตรวจสอบปลั๊กไฟ สายไฟ และปุ่ม Power",
        "ปริ้นไม่ออก" => "ตรวจสอบสาย USB, WiFi และหมึกในเครื่อง",
        "เน็ตหลุด" => "ลองรีสตาร์ท Access Point หรือแจ้ง IT Support",
        "HIS เข้าไม่ได้" => "อาจเป็นปัญหาเซิร์ฟเวอร์ ให้แจ้งฝ่าย IT"
    ];

    if (isset($faq[$text])) {
        return $faq[$text];
    }

    return "ขออภัยค่ะ ระบบไม่พบคำตอบสำหรับ: \"$text\"\nกรุณาติดต่อแอดมิน: $admin_line_id";
}

function replyMessage($token, $replyToken, $text)
{

    $url = 'https://api.line.me/v2/bot/message/reply';

    $data = [
        'replyToken' => $replyToken,
        'messages' => [
            ['type' => 'text', 'text' => $text]
        ]
    ];

    $headers = [
        "Content-Type: application/json",
        "Authorization: Bearer $token"
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}
