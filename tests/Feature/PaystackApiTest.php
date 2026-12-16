<?php

use GuzzleHttp\Promise\Create;
use GuzzleHttp\Psr7\Response;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use InitAfricaHQ\Cashier\Paystack;
use Psr\Http\Message\RequestInterface;

it('checks Paystack\'s TLS certificate', function () {
    Config::set('cashier-paystack.secret_key', 'sk_test');
    $options = null;
    Http::globalMiddleware(function () use (&$options) {
        return function (RequestInterface $request, array $sent) use (&$options) {
            $options = $sent;

            return Create::promiseFor(new Response(200, ['Content-Type' => 'application/json'], '{"status":true}'));
        };
    });

    expect(Paystack::api('/plan', 'get')->json('status'))->toBeTrue()
        ->and($options['verify'] ?? true)->not->toBeFalse();
});
