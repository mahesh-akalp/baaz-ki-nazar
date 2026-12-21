@php
    $selCats = collect($selectedCats ?? [])->map(fn ($v) => (int) $v)->all();
    $selSubs = collect($selectedSubs ?? [])->map(fn ($v) => (int) $v)->all();
@endphp
<div class="field wide taxonomy-widget">
    <span class="field-label">Also show this story in (the primary category is already included)</span>
    <div class="tax-chips tax-cats">
        @foreach($taxonomyCategories as $cat)
            <label class="tax-chip" data-cat="{{ $cat->id }}">
                <input type="checkbox" name="category_ids[]" value="{{ $cat->id }}" @checked(in_array($cat->id, $selCats))>
                <span>{{ $cat->name }}</span>
            </label>
        @endforeach
    </div>

    @foreach($taxonomyCategories as $cat)
        @if($cat->subCategories->isNotEmpty())
            <div class="tax-sub-group" data-cat="{{ $cat->id }}" style="display:none;">
                <span class="field-label">{{ $cat->name }}: divisions</span>
                <div class="tax-chips">
                    @foreach($cat->subCategories as $sub)
                        <label class="tax-chip">
                            <input type="checkbox" name="sub_category_ids[]" value="{{ $sub->id }}" @checked(in_array($sub->id, $selSubs))>
                            <span>{{ $sub->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
</div>