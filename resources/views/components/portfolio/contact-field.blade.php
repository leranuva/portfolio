<div class="portfolio-field">
    <label for="{{ $id }}">{{ $label }} @unless($required)<span class="portfolio-field__optional">({{ __('portfolio.contact.optional') }})</span>@endunless</label>
    @if($kind === 'select')
        <select name="{{ $name }}" id="{{ $id }}" @required($required)
                @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
            <option value="">{{ __('portfolio.contact.select') }}</option>
            @foreach($options as $key => $option)
                <option value="{{ $key }}" @selected($value === $key)>{{ $option }}</option>
            @endforeach
        </select>
    @elseif($kind === 'textarea')
        <textarea name="{{ $name }}" id="{{ $id }}" rows="{{ $rows }}" maxlength="{{ $maxlength }}" @required($required)
                  @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>{{ $value }}</textarea>
    @else
        <input name="{{ $name }}" id="{{ $id }}" type="{{ $kind }}" value="{{ $value }}" maxlength="{{ $maxlength }}" @required($required)
               @if($autocomplete) autocomplete="{{ $autocomplete }}" @endif
               @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
    @endif
    @error($name)
        <p id="{{ $id }}-error" class="portfolio-field-error">{{ $message }}</p>
    @enderror
</div>
