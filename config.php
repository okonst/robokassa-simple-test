<?php

/**
 * Конфиг тестовой системы Robokassa
 *
 * Необходимо вставить параметры Вашего магазина, которые указаны на
 * странице технических настроек Вашего магазина в сервисе Robokassa.
 *
 */


// Редирект url в случае успеха платежа
const SUCCESS_URL = "http://planior.local/redirect/payment/robokassa/success";

// Редирект url в случае неудачи платежа
const FAIL_URL = "http://planior.local/redirect/payment/robokassa/fail";

// Url для уведомлений webhook
const WEBHOOK_URL = "http://planior.local/webhook/payment/robokassa";

// ID магазина
const MERCHANT_LOGIN = "planior.com";

// Тестовый пароль 1 в Робокассе
const PAYMENT_PASS = "kuaGjMhu5ATd4PP30Q9Z";

// Тестовый пароль 2 в Робокассе
const VALIDATION_PASS = "CCi5IGZ1mF9IMqFzb6l4";
	


?>
