<?php


namespace saber\WorkWechat\Tests;

use PHPUnit\Framework\TestCase;
use saber\WorkWechat\Core\Interfaces\TokenHandleInterface;
use saber\WorkWechat\Factory;

class TokenTest implements TokenHandleInterface
{

    public static function getInstance(): TokenHandleInterface
    {
        return new static();
    }

    public function getAccessToken(): string
    {
        return 'test-token';
    }
}
