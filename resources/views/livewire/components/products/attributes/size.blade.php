<div>
    <li class="attribute__item" title="{{$attributeValue['nome']}}">
        <span class="attribute__size" 
            wire:click="$emit('addAttrValue',{{$attributeValue}})"
        >
            {{$attributeValue['nome']}}
        </span>
    </li>
</div>