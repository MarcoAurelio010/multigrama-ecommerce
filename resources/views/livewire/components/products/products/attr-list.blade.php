<div class="attribute">
    <div class="attribute__name">
        {{$attributeValues[0]['atributo']['nome']}}
    </div>
    {{-- TODO: Listagem de atributos em formato de select comentado --}}
    {{-- @if($attributeValues[0]['atributo']['tipo'] === App\Models\Atributos::TYPE_SELECT)
        <livewire:components.products.products.attr-item :attributeValues="$attributeValues" :key="'att_item_'.$attributeValue['id']"/>
    @else --}}
        <ul class="attribute__list">
            @foreach ($attributeValues as $attributeValue)
                @if($attributeValue['atributo']['tipo'] === App\Models\Atributos::TYPE_SIZE)
                    <livewire:components.products.attributes.size :attributeValue="$attributeValue" :key="'size_'.$attributeValue['id']"/>
                @elseif($attributeValue['atributo']['tipo'] === App\Models\Atributos::TYPE_COLOR)
                    <livewire:components.products.attributes.color :attributeValue="$attributeValue" :key="'color_'.$attributeValue['id']"/>
                @endif
            @endforeach
        </ul>
    {{-- @endif --}}
</div>   