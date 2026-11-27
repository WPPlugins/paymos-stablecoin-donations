<?php

declare(strict_types=1);

namespace PaymosGivewpVendor\Paymos;

use PaymosGivewpVendor\Paymos\Http\CurlTransport;
use PaymosGivewpVendor\Paymos\Http\RetryPolicy;
use PaymosGivewpVendor\Paymos\Http\RetryingTransport;
use PaymosGivewpVendor\Paymos\Http\TransportInterface;
use PaymosGivewpVendor\Paymos\Resources\Balances;
use PaymosGivewpVendor\Paymos\Resources\Invoices;
use PaymosGivewpVendor\Paymos\Resources\PaymentChannelDeposits;
use PaymosGivewpVendor\Paymos\Resources\PaymentChannels;
use PaymosGivewpVendor\Paymos\Resources\Refunds;
use PaymosGivewpVendor\Paymos\Resources\System;
use PaymosGivewpVendor\Paymos\Resources\Withdrawals;

final class Client
{
    /** @var ClientConfig */
    private $config;

    /** @var TransportInterface */
    private $transport;

    /** @var callable */
    private $clock;

    public function __construct(ClientConfig $config, ?TransportInterface $transport = null, ?callable $clock = null)
    {
        $this->config = $config;
        $this->transport = $transport ?: new RetryingTransport(new CurlTransport(), RetryPolicy::default());
        $this->clock = $clock ?: static function () {
            return time();
        };
    }

    public function invoices()
    {
        return new Invoices($this->config, $this->transport, $this->clock);
    }

    public function withdrawals()
    {
        return new Withdrawals($this->config, $this->transport, $this->clock);
    }

    public function refunds(): Refunds
    {
        return new Refunds($this->config, $this->transport, $this->clock);
    }

    public function paymentChannels()
    {
        return new PaymentChannels($this->config, $this->transport, $this->clock);
    }

    /** The confirmed-deposit FEED — one page per call, no iterator; see PaymentChannelDeposits. */
    public function paymentChannelDeposits()
    {
        return new PaymentChannelDeposits($this->config, $this->transport, $this->clock);
    }

    public function balances()
    {
        return new Balances($this->config, $this->transport, $this->clock);
    }

    public function system()
    {
        return new System($this->config, $this->transport, $this->clock);
    }
}
