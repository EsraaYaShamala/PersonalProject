<div>
    <x-input-label for="title" :value="__('Title')" />
    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $language->title)" required
        autofocus autocomplete="title" />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>
<button class="mt-4 bg-green-600 text-white text-lg  rounded-md px-4 py-1 hover:bg-green-700 duration-300"
    type="submit">Save</button>
