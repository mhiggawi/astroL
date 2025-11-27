<?php
// n8n Webhook Configuration
// Configure your n8n webhook URLs here

// n8n webhook URLs - UPDATE THESE WITH YOUR n8n WEBHOOK URLs
// After importing workflows to n8n, copy the Production Webhook URLs here
define('N8N_WEBHOOK_OTP', 'https://n8n.clouditech-me.com/webhook/astro-send-otp');

// n8n webhook URL for visit registration notification
define('N8N_WEBHOOK_VISIT', 'https://n8n.clouditech-me.com/webhook/astro-visit-notification');

// n8n webhook URL for card reset notification
define('N8N_WEBHOOK_RESET', 'hhttps://n8n.clouditech-me.com/webhook/astro-reset-notification');

// WasenderAPI Token - Get this from https://www.wasenderapi.com/
// From the sample file, the token format is: Bearer YOUR_TOKEN
define('WASENDER_API_TOKEN', '8a13eec29f21d961de73566ba5bf71693cd6a22ce3bcec04f009cda5d4da7788');

/**
 * Send data to n8n webhook
 * @param string $webhook_url The webhook URL
 * @param array $data The data to send
 * @return bool Success status
 */
function send_to_n8n($webhook_url, $data) {
    $ch = curl_init($webhook_url);

    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ($http_code >= 200 && $http_code < 300);
}

/**
 * Generate 6-digit OTP code
 * @return string 6-digit OTP
 */
function generate_otp() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

/**
 * Send OTP via WhatsApp through n8n
 * @param string $phone_number Customer phone number
 * @param string $otp The OTP code
 * @param string $customer_name Customer name (optional)
 * @return bool Success status
 */
function send_otp_whatsapp($phone_number, $otp, $customer_name = '') {
    $data = array(
        'phone_number' => $phone_number,
        'otp' => $otp,
        'customer_name' => $customer_name,
        'timestamp' => date('Y-m-d H:i:s')
    );

    return send_to_n8n(N8N_WEBHOOK_OTP, $data);
}

/**
 * Send visit registration notification via WhatsApp through n8n
 * @param string $phone_number Customer phone number
 * @param string $customer_name Customer name
 * @param int $current_visits Current visit count
 * @param int $remaining_visits Remaining visits needed
 * @return bool Success status
 */
function send_visit_notification($phone_number, $customer_name, $current_visits, $remaining_visits) {
    $message = "تم تسجيل دخولك تبقى لك {$remaining_visits}";
    if ($remaining_visits == 1) {
        $message .= " زيارة";
    } else {
        $message .= " زيارات";
    }
    $message .= " للحصول على الجائزة";

    $data = array(
        'phone_number' => $phone_number,
        'customer_name' => $customer_name,
        'current_visits' => $current_visits,
        'remaining_visits' => $remaining_visits,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    );

    return send_to_n8n(N8N_WEBHOOK_VISIT, $data);
}

/**
 * Send card reset notification via WhatsApp through n8n
 * @param string $phone_number Customer phone number
 * @param string $customer_name Customer name
 * @return bool Success status
 */
function send_reset_notification($phone_number, $customer_name) {
    $message = "تم ترسيت عداد الدخول لك نتمنى زيارتك في أقرب وقت";

    $data = array(
        'phone_number' => $phone_number,
        'customer_name' => $customer_name,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    );

    return send_to_n8n(N8N_WEBHOOK_RESET, $data);
}

/**
 * Store OTP in database
 * @param mysqli $link Database connection
 * @param string $phone_number Phone number
 * @param string $otp OTP code
 * @return bool Success status
 */
function store_otp($link, $phone_number, $otp) {
    // Delete old OTPs for this phone number (older than 10 minutes)
    $delete_sql = "DELETE FROM otp_codes WHERE phone_number = ? OR created_at < DATE_SUB(NOW(), INTERVAL 10 MINUTE)";
    if ($delete_stmt = $link->prepare($delete_sql)) {
        $delete_stmt->bind_param("s", $phone_number);
        $delete_stmt->execute();
        $delete_stmt->close();
    }

    // Insert new OTP
    $insert_sql = "INSERT INTO otp_codes (phone_number, otp_code, created_at, expires_at) VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 5 MINUTE))";
    if ($stmt = $link->prepare($insert_sql)) {
        $stmt->bind_param("ss", $phone_number, $otp);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
    return false;
}

/**
 * Verify OTP
 * @param mysqli $link Database connection
 * @param string $phone_number Phone number
 * @param string $otp OTP code to verify
 * @return bool Valid or not
 */
function verify_otp($link, $phone_number, $otp) {
    $sql = "SELECT id FROM otp_codes WHERE phone_number = ? AND otp_code = ? AND expires_at > NOW()";
    if ($stmt = $link->prepare($sql)) {
        $stmt->bind_param("ss", $phone_number, $otp);
        $stmt->execute();
        $stmt->store_result();
        $valid = ($stmt->num_rows == 1);
        $stmt->close();

        // Delete OTP after verification attempt
        if ($valid) {
            $delete_sql = "DELETE FROM otp_codes WHERE phone_number = ?";
            if ($delete_stmt = $link->prepare($delete_sql)) {
                $delete_stmt->bind_param("s", $phone_number);
                $delete_stmt->execute();
                $delete_stmt->close();
            }
        }

        return $valid;
    }
    return false;
}
?>
