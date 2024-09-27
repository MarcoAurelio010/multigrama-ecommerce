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
    protected $signature = 'pagseguro:update-payment';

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
        echo "Iniciando atualização de pagamentos do PagSeguro\n";

        $service = app()->make(PagSeguroService::class);

        try {
            $hoursToCheck = (((int) config('pagseguro.boleto_days_to_expire')) * 24) + 1;
            $service->updatePaymentJob($hoursToCheck);
            return 1;
        } catch (\Throwable $th) {
            throw $th;
            return 0;
        }
    }
}
