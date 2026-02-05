<div class="accordion" id="accordionExample">
    {{-- <pre>
    @php
        var_dump($parent_options);
    @endphp
    </pre> --}}
    @foreach ($parent_options as $row)
        <div class="accordion-item">
            <h2 class="accordion-header" id="heading{{ $row->id }}">
                <button class="accordion-button p-2 @if($loop->iteration == 1) collapsed @endif" type="button" data-bs-toggle="collapse" data-bs-target="#parent_{{ $row->id }}"
                    aria-expanded="@if($loop->iteration == 1) true @else false @endif" aria-controls="parent_{{ $row->id }}">
                    {{ $row->ancestorCustomOption->name }}
                </button>
            </h2>
            <div id="parent_{{ $row->id }}" class="accordion-collapse collapse @if($loop->iteration == 1) show  @endif " aria-labelledby="heading{{ $row->id }}" data-bs-parent="#accordionExample">
                <div class="accordion-body pt-0">
                    <ul class="list-group">
                        @foreach ($row->ancestorCustomOption->children as $child)
                            <li class="list-group-item border-0 p-0">
                                <input class="form-check-input child_options me-1" type="checkbox" name="child_option[]" value="{{ $child->id }}" id="child_option_{{ $child->id }}">
                                <input type="hidden" name="child_option_type[]" value="{{ $row->ancestorCustomOption->name }}">
                                <small class="form-check-label" for="child_option_{{ $child->id }}">{{ $child->name }}</small>
                                @if ($child->resource->isNotEmpty())
                                    <ul class="list-group">
                                        @foreach ($child->resource as $resource)
                                            @if(!empty($resource->custom_option_values))
                                                <li class="list-group-item ms-4 border-0 p-0">
                                                    <input class="form-check-input resources me-1" type="checkbox" name="resources[{{$child->id}}][]" value="{{ $resource->id }}" id="resource_{{ $resource->id }}">
                                                    <small class="form-check-label" for="resource_{{ $resource->id }}">{{ $resource->custom_option_values }}</small>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endforeach
</div>
