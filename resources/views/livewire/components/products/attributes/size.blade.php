<div>
    <li class="attribute__item {{$ativo ? 'active' : ''}}" title="{{$attributeValue['nome']}}">
        <span class="attribute__size" 
            wire:click="$emit('addAttrValue',{{$attributeValue}})"
        >
            {{$attributeValue['nome']}}
        </span>
    </li>
</div>