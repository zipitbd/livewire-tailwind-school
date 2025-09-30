<div>
    <!-- Comment Form -->
<div class="max-w-[85rem] px-4 py-3 sm:px-6 lg:px-8 lg:py-3 mx-auto">
  <div class="mx-auto max-w-2xl">
    <div class="text-center">
      <h2 class="text-xl text-gray-800 font-bold sm:text-3xl dark:text-white">
        Edit Student
      </h2>
    </div>

    <!-- Card -->
    <div class="mt-5 p-4 relative z-10 bg-white border border-gray-200 rounded-xl sm:mt-10 md:p-10 dark:bg-neutral-900 dark:border-neutral-700">
      <form  wire:submit="save">
        <div class="mb-4 sm:mb-8">
          <label for="first_name" class="block mb-2 text-sm font-medium dark:text-white">First Name</label>
          <input wire:model="first_name" type="text" id="first_name" class="py-2.5 sm:py-3 px-4 block w-full border-gray-200 rounded-lg bg-gray-100 sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="First name">
          @error('first_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4 sm:mb-8">
          <label for="last_name" class="block mb-2 text-sm font-medium dark:text-white">Last Name</label>
          <input wire:model="last_name" type="text" id="last_name" class="py-2.5 sm:py-3 px-4 block w-full border-gray-200 rounded-lg bg-gray-100 sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Last name">
          @error('last_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4 sm:mb-8">
          <label for="age" class="block mb-2 text-sm font-medium dark:text-white">Age</label>
          <input wire:model="age" type="number" id="age" class="py-2.5 sm:py-3 px-4 block w-full border-gray-200 rounded-lg bg-gray-100 sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Age">
          @error('age') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div>
          <label for="grade" class="block mb-2 text-sm font-medium dark:text-white">Grade</label>
          <select wire:model="grade" id="grade" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg bg-gray-100 text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600">
            <option selected="">Select Grade</option>
            @foreach($grades as $grade)
                <option wire:key="{{ $grade->id }}" value="{{ $grade->id }}">{{ $grade->name }}</option>
            @endforeach
          </select>
          @error('grade') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="mt-6 grid">
          <button wire:click="delete({{ $grade->id }})" type="submit" class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">
            <div wire:loading class="animate-spin inline-block size-6 border-3 border-current border-t-transparent text-white rounded-full dark:text-white" role="status" aria-label="loading">
                <span class="sr-only">Loading...</span>
            </div>
            Update
        </button>
        </div>
      </form>
    </div>
    <!-- End Card -->
  </div>
</div>
<!-- End Comment Form -->
</div>
