<div>
    <li class="attribute__item {{$ativo ? 'active' : ''}}" title="{{$attributeValue['nome']}}">
        <span class="attribute__color" 
        @if(filled($attributeValue['cor_hexa'])) style="background-color: {{'#'.$attributeValue['cor_hexa']}}" @elseif(filled($attributeValue['imagem'])) style="background-image: url({{asset($attributeValue::DIR_UPLOADS_IMAGES.'/'.$attributeValue['imagem'])}}) @endif"
            wire:click="$emit('addAttrValue',{{$attributeValue}})"
        >
        </span>
    </li>
</div>