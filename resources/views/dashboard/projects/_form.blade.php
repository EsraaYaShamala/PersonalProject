<div>
    <x-input-label for="title" :value="__('Title')" />
    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $project->title)" autofocus
        autocomplete="title" />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="image" :value="__('Image')" />
    <x-text-input id="image" class="block mt-1 w-full" type="file" name="image" autocomplete="image" />
    <x-input-error :messages="$errors->get('image')" class="mt-2" />
    @if (!empty($project->image))
        <img src="{{ asset($project->image) }}" class="w-24 mt-2 rounded" alt="Old Image">
    @endif
</div>
<div class="mt-4">
    <x-input-label for="link" :value="__('Link')" />
    <x-text-input id="link" class="block mt-1 w-full" type="text" name="link" :value="old('link', $project->link)" autofocus
        autocomplete="link" />
    <x-input-error :messages="$errors->get('link')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="description" :value="__('Description')" />
    <x-textarea id="description" class="block mt-1 w-full" type="text" name="description" rows=5
        autocomplete="description">{{ old('description', $project->description) }}</x-textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>
<button class="mt-4 bg-green-600 text-white text-lg  rounded-md px-4 py-1 hover:bg-green-700 duration-300"
    type="submit">Save</button>
