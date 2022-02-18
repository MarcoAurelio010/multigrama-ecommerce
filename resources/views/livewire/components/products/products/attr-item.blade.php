<div>
    <select class="attribute__item">
        <option value="" selected disabled>Selecione</option>
        @foreach ($attributeValues as $attributeValue)
            <option value="{{$attributeValue['id']}}"
            wire:click="$emit('addAttrValue',{{$attributeValue}})"
            >
                {{$attributeValue['nome']}}
            </option>
        @endforeach
    </select>
</div>