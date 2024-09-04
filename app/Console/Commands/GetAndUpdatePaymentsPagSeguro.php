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
    public function handle($lastHoursProp = 1)
    {
        echo "Iniciando atualização de pagamentos do PagSeguro\n";

        $service = app()->make(PagSeguroService::class);

        try {
            // $lastHours = $this->option('lastHours') ?? $lastHoursProp;
            $lastHours = $lastHoursProp;
            $service->updatePaymentJob($lastHours);
            return 1;
        } catch (\Throwable $th) {
            throw $th;
            return 0;
        }
    }
}
