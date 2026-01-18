<div>
    <x-input-label for="title" :value="__('Title')" />
    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $experience->title)" required
        autofocus autocomplete="title" />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="company" :value="__('Company')" />
    <x-text-input id="company" class="block mt-1 w-full" type="text" name="company" :value="old('company', $experience->company)" required
        autofocus autocomplete="company" />
    <x-input-error :messages="$errors->get('company')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="location" :value="__('Location')" />
    <x-text-input id="location" class="block mt-1 w-full" type="text" name="location" :value="old('location', $experience->location)" required
        autofocus autocomplete="location" />
    <x-input-error :messages="$errors->get('location')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="start_date" :value="__('Start Date')" />
    <x-text-input id="start_date" class="block mt-1 w-full" type="date" name="start_date" :value="old('start_date', $experience->start_date)" required
        autofocus autocomplete="start_date" />
    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="end_date" :value="__('End Date')" />
    <x-text-input id="end_date" class="block mt-1 w-full" type="date" name="end_date" :value="old('end_date', $experience->end_date)" required
        autofocus autocomplete="end_date" />
    <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="description" :value="__('Description')" />
    <x-textarea id="description" class="block mt-1 w-full" type="text" name="description" rows=5 required autofocus
        autocomplete="description">{{ old('description', $experience->description) }}</x-textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>
<button class="mt-4 bg-green-600 text-white text-lg  rounded-md px-4 py-1 hover:bg-green-700 duration-300"
    type="submit">Save</button>
