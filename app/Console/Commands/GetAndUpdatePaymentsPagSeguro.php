<?php

namespace App\Console\Commands;

use App\Services\PagSeguroService;
use Illuminate\Console\Command;

class GetAndUpdatePaymentsPagSeguro extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pagseguro:update-payment {--lastHours=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get payments pagseguro in last hour and update in database.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {

        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $lastHours = $this->option('lastHours');
        /** @var PagSeguroService */
        $service = app()->make(PagSeguroService::class);
        $paymentsPS = $service->getPaymentsPagSeguro($lastHours);
        if ($paymentsPS !== 'error') {
            $response = $service->updatePaymentOld($paymentsPS);
            if ($response === 'success') {
                return 1;
            }
        }
        return 0;
    }
}
