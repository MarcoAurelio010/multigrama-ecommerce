@extends('layouts.admin')

@section('content')

<div class="admin__header flex space">
    <div class="container-fluid">
        <div class="admin__header__block">
            <h1 class="admin__header__title">Home - dashboard</h1>
        </div>
    </div>
</div>    

<div class="container-fluid">
    <div class="dashboard__grid">
        <div class="dashboard__filter">
            <label for="periodo">Filtrar por período</label>
            <select class="custom-select" onchange="window.location.href=this.value;">
                @foreach ($ranges as $key => $range)
                    <option value="{{ route('admin.dashboard',['rangeSelected' => $key]) }}" @if($rangeSelected == $key) selected @endif>{{$range}}</option>
                @endforeach
            </select>
        </div>
    
        <div class="dashboard__item">
            <h2>produto mais vendido</h2>
            <div class="dashboard__item__wrapper">
                @if(filled($product))
                    <img src="{{asset(!empty($product->imagens) && isset($product->imagens[0]->source) && !blank($product->imagens[0]->source) ? 'img/uploads/products/'.$product->imagens[0]->source : 'img/uploads/products/produto_placeholder.jpg')}}" alt="Imagem do produto">
                    <p>{{$product->nome}}</p>
                    <strong>
                        {{formatPrice($product->preco)}}
                    </strong>
                @else
                    <p class="text-center">Não há produto mais vendido no momento</p>
                @endif
            </div>
        </div>
        <div class="dashboard__item">
            <h2>Total de vendas</h2>
            <div class="dashboard__item__wrapper">
                <p class="dashboard__item__price">R$
                    <strong>{{$valueSales}}</strong>
                </p>
            </div>
        </div>
        <div class="dashboard__item">
            <h2>Ticket médio</h2>
            <div class="dashboard__item__wrapper">
                <p class="dashboard__item__price">R$
                    <strong>{{$valueAverage}}</strong>
                </p>
            </div>
        </div>
    
        <div class="dashboard__orders custom__table__scrollbar">
            <table>
                <tr>
                    <h2>Pedidos em aberto</h2>
                </tr>
                <tr>
                    <th>Pedido</th>
                    <th>Valor</th>
                    <th>Status</th>
                </tr>
                @if(count($ordersOpen) === 0)
                    <tr class="strip">
                        <td colspan="3" class="text-center py-1">Não há pedidos em aberto no momento</td>
                    </tr>
                @endif
                @foreach ($ordersOpen as $key => $order)
                    <tr @if($key % 2 != 0) class="strip" @endif>
                        <td>{{$order->id}}</td>
                        <td>{{formatPrice($order->preco_total)}}</td>
                        <td>{{config('translate.orders.status.'.$order->status)}}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    
        <div id="dashboardChart"></div>
    </div>
</div>

<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawChart);

    var salesByMonth = <?php echo json_encode($salesByMonths); ?>


    function drawChart() {
      var data = google.visualization.arrayToDataTable(salesByMonth);

      var options = {
        title: 'vendas no período',
        vAxis: {minValue: 0},
        colors: ['B08B4C'],
      };

      var chart = new google.visualization.AreaChart(document.getElementById('dashboardChart'));
      chart.draw(data, options);
    }
</script>

@endsection
