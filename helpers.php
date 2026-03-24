<?php
function setFlash($type, $message) {
    $_SESSION['flash_msg'] = [
        'type' => $type,
        'message' => $message
    ];
}

function displayFlash() {
    if (isset($_SESSION['flash_msg'])) {
        $flash = $_SESSION['flash_msg'];
        $bg = ($flash['type'] == 'success') ? '#dcfce7' : '#ffeaa7';
        $color = ($flash['type'] == 'success') ? '#166534' : '#d63031';
        echo "<div style='padding:15px; background:$bg; color:$color; border-radius:10px; margin-bottom:20px; font-weight:bold; border-left:5px solid $color;'>
                {$flash['message']}
              </div>";
        unset($_SESSION['flash_msg']);
    }
}