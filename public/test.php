<?php
if (function_exists('openssl_cipher_iv_length')) {
    echo "Hàm openssl_cipher_iv_length đã hoạt động!";
} else {
    echo "Hàm openssl_cipher_iv_length chưa hoạt động.";
}