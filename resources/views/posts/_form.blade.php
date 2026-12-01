{{-- Спільна форма для створення і редагування. $post = null під час створення. --}}
@php
    $input = 'w-full rounded border border-slate-300 px-3 py-2 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-200';
    $selectedTags = old('tags', $post?->tags->pluck('id')->all() ?? []);
@endphp

@if ($errors->any())
    <div role="alert" class="mb-6 rounded border border-red-300 bg-red-50 px-4 py-3 text-red-800">
        Please fix the {{ Str::plural('error', $errors->count()) }} below.
    </div>
@endif

<div class="space-y-5">
    <div>
        <label for="title" class="mb-1 block font-medium">Title</label>
        <input id="title" name="title" type="text" value="{{ old('title', $post?->title) }}" required maxlength="255"
               class="{{ $input }}" @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
        @error('title') <p id="title-error" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category_id" class="mb-1 block font-medium">Category</label>
        <select id="category_id" name="category_id" class="{{ $input }}"
                @error('category_id') aria-invalid="true" aria-describedby="category_id-error" @enderror>
            <option value="">No category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $post?->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p id="category_id-error" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
    </div>

    <fieldset>
        <legend class="mb-1 font-medium">Tags <span class="text-sm font-normal text-slate-600">(up to 5)</span></legend>
        <div class="flex flex-wrap gap-3">
            @foreach ($tags as $tag)
                <label class="flex items-center gap-1.5">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" class="h-4 w-4" @checked(in_array($tag->id, $selectedTags))>
                    #{{ $tag->name }}
                </label>
            @endforeach
        </div>
        @error('tags') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
        @error('tags.*') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
    </fieldset>

    <div>
        <label for="content" class="mb-1 block font-medium">Lesson text</label>
        <textarea id="content" name="content" rows="10" required class="{{ $input }}"
                  @error('content') aria-invalid="true" aria-describedby="content-error" @enderror>{{ old('content', $post?->content) }}</textarea>
        @error('content') <p id="content-error" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image" class="mb-1 block font-medium">Image <span class="text-sm font-normal text-slate-600">(JPG, PNG or WebP, max 2 MB)</span></label>
        @if ($post?->image_path)
            <img src="{{ Storage::url($post->image_path) }}" alt="Current image for {{ $post->title }}" class="mb-2 max-h-40 rounded">
            <label class="mb-2 flex items-center gap-1.5 text-sm">
                <input type="checkbox" name="remove_image" value="1" class="h-4 w-4"> Remove current image
            </label>
        @endif
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
               class="block w-full text-sm file:mr-3 file:rounded file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-indigo-800"
               @error('image') aria-invalid="true" aria-describedby="image-error" @enderror>
        @error('image') <p id="image-error" class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
    </div>
</div>
