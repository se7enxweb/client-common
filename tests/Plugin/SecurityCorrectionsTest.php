<?php

declare(strict_types=1);

namespace Tests\Http\Client\Common\Plugin;

use Http\Client\Common\Plugin\CookiePlugin;
use Http\Client\Common\Plugin\RedirectPlugin;
use Http\Message\CookieJar;
use Http\Promise\FulfilledPromise;
use Nyholm\Psr7\Request;
use Nyholm\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

/**
 * The two security corrections of 2.7.5, seen from outside: what does the other server receive?
 *
 * The workflow also runs this class with the two plugins of 2.4.0, the last original version for Symfony 3.4. There the
 * three tests named testNo... must fail and the other two must pass.
 */
class SecurityCorrectionsTest extends TestCase
{
    public function testNoCookieFromAnotherDomain(): void
    {
        // GHSA-c864-42vw-6fh2: the dot of the domain matched any character
        $this->assertSame('', $this->cookieSentTo('www.example.com', 'www-example.com', 'www.example.com'));
    }

    public function testNoCookieForATopLevelDomain(): void
    {
        // GHSA-c864-42vw-6fh2
        $this->assertSame('', $this->cookieSentTo('www.example.com', 'other.com', 'com'));
    }

    public function testNoCredentialsAfterARedirectionToAnotherHost(): void
    {
        // GHSA-rgp7-38fv-5m7h
        $sent = $this->requestAfterRedirection('https://other.example.net/b');

        $this->assertSame('other.example.net', $sent->getUri()->getHost());
        $this->assertSame(['', ''], [$sent->getHeaderLine('Authorization'), $sent->getHeaderLine('Cookie')]);
    }

    public function testCookieOfTheParentDomainIsSent(): void
    {
        $this->assertSame('name=value', $this->cookieSentTo('shop.example.com', 'www.example.com', 'example.com'));
    }

    public function testCredentialsStayOnTheSameHost(): void
    {
        $sent = $this->requestAfterRedirection('https://www.example.com/b');

        $this->assertSame('/b', $sent->getUri()->getPath());
        $this->assertSame(['Basic abc', 'name=value'], [$sent->getHeaderLine('Authorization'), $sent->getHeaderLine('Cookie')]);
    }

    /**
     * The Cookie header a host receives after another host has sent a cookie for a domain.
     */
    private function cookieSentTo(string $host, string $sender, string $domain): string
    {
        $plugin = new CookiePlugin(new CookieJar());
        $first = static function (): void {
        };
        $plugin->handleRequest(new Request('GET', 'https://'.$sender.'/'), static function () use ($domain) {
            return new FulfilledPromise(new Response(200, ['Set-Cookie' => 'name=value; Domain='.$domain]));
        }, $first)->wait();

        $header = null;
        $plugin->handleRequest(new Request('GET', 'https://'.$host.'/'), static function (RequestInterface $request) use (&$header) {
            $header = $request->getHeaderLine('Cookie');

            return new FulfilledPromise(new Response(200));
        }, $first)->wait();

        return (string) $header;
    }

    private function requestAfterRedirection(string $target): RequestInterface
    {
        $sent = null;
        (new RedirectPlugin())->handleRequest(
            new Request('GET', 'https://www.example.com/a', ['Authorization' => 'Basic abc', 'Cookie' => 'name=value']),
            static function () use ($target) {
                return new FulfilledPromise(new Response(302, ['Location' => $target]));
            },
            static function (RequestInterface $request) use (&$sent) {
                $sent = $request;

                return new FulfilledPromise(new Response(200));
            }
        )->wait();

        return $sent;
    }
}
