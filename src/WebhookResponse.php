<?php

declare(strict_types=1);

namespace IWD\PaymentSdk;

/** Ответ Payment на переданное уведомление внешнего платёжного провайдера */
final readonly class WebhookResponse
{
    public function __construct(
        public int $statusCode,
        public string $body,
        public string $contentType = 'application/json',
    ) {
    }
}
