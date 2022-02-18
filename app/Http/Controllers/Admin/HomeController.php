<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PedidoService;
use App\Services\ProdutoPedidoService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    /** @var PedidoService */
    public $orderService;

    /** @var ProdutoPedidoService */
    public $productOrderService;

    public function __construct(PedidoService $orderService, ProdutoPedidoService $productOrderService)
    {
        $this->orderService = $orderService;
        $this->productOrderService = $productOrderService;
    }

    public function dashboard(Request $request)
    {
        $rangeSelected = array_key_exists('rangeSelected', $request->all()) ? $request->rangeSelected : 1;
        $dateFilter[0] = Carbon::now()->subYears($rangeSelected);
        $dateFilter[1] = Carbon::now();

        $ordersOpen = $this->orderService->getOpenOrders();

        $product = $this->productOrderService->bestSellingProduct($dateFilter);

        $totalSales = $this->orderService->sumSales($dateFilter);
        $valueSales = number_format($totalSales, 2, ",", ".");

        $averageSales = $this->orderService->averageSales($dateFilter);
        $valueAverage = number_format($averageSales, 2, ",", ".");

        $ranges = [
            1 => 'Último ano',
            2 => 'Últimos 2 anos',
        ];

        $orders = $this->orderService->getShippedAndDateFilter($dateFilter);
        $groupOrdersByDate = $orders->groupBy(function ($item, $key) {
            return Carbon::parse($item['created_at'])->format('m/Y');
        });
        $salesByMonth = $groupOrdersByDate->map->count();
        for (; $dateFilter[1] > $dateFilter[0]; $dateFilter[1]->subMonth()) {
            if (!$salesByMonth->has($dateFilter[1]->format('m/Y'))) {
                $salesByMonth->put($dateFilter[1]->format('m/Y'), 0);
            }
        }
        $orderSalesByDate = $salesByMonth->toArray();
        uksort($orderSalesByDate, function ($dt1, $dt2) {
            return strtotime('01/' . $dt1) - strtotime('01/' . $dt2);
        });

        $salesByMonths[] = ['Data', 'Vendas'];
        foreach ($orderSalesByDate as $key => $saleByMonth) {
            $salesByMonths[] = [$key, $saleByMonth];
        }

        return view('admin.home-dashboard')->with(compact('ordersOpen', 'product', 'valueSales', 'valueAverage', 'ranges', 'rangeSelected', 'salesByMonths'));
    }
}
