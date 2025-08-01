@props([
    'label' => __('common.File'),
    'message' => '',
    'multiple' => 'false',
    'type' => 'file',
    'name' => 'file',
    'note' => '',
    'required' => 'false',
    'media_id' => null,
    'accept' => $type === 'image' ? 'image/*' : 'image/*,.pdf'
])

<div class="primary_input single-uploader">
    <label class="primary_input_label" for="file_{{$name}}_input">
        {{$label}} ({{ __('Image/PDF') }})
        @if($required == 'true')
            <span class="required_mark"> *</span>
        @endif
    </label>
    
    <div class="primary_file_uploader">
        <input class="primary-input file_amount" type="text"
               id="file_{{$name}}"
               placeholder="{{trans('common.Browse') }}"
               readonly="">
               
        <button class="" type="button">
            <label class="primary-btn small fix-gr-bg"
                   for="file_{{$name}}_input"
            >{{__('common.Browse') }}</label>
        </button>
    </div>
    
    <!-- Actual file input that will be submitted -->
    <input type="file" 
           id="file_{{$name}}_input" 
           name="{{$name}}" 
           class="d-none" 
           @if($multiple == 'true') multiple @endif
           accept="{{$accept}}">
    
    @if(!empty($note))
        <p class="image_size">{{$note}}</p>
    @endif
</div>

@push('script')
<script>
    $(document).ready(function() {
        $('.primary_file_uploader').each(function() {
            const container = $(this);
            const input = container.next('input[type="file"]');
            
            container.find('button').on('click', function() {
                input.click();
            });
            
            input.on('change', function(e) {
                const files = e.target.files;
                if (files.length > 0) {
                    container.find('.file_amount').val(files[0].name);
                } else {
                    container.find('.file_amount').val('');
                }
            });
        });
    });
</script>
@endpush