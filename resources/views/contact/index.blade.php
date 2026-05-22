<x-site-layout title="Contact">

 <x-flash-message/>

    <div class="w-[90%] max-w-lg mx-auto mt-8">
        <div class="bg-white rounded-2xl shadow-sm border border-black/10 p-6">
            <h1 class="text-xl font-semibold text-gray-800 mb-6">Contact the admin!</h1>

            <form method="POST" action="{{ route('contact.store') }}">
                @csrf

                <div class="flex flex-col gap-4">
                    <div>

                        <x-form-fields.text-area-input

                            name="question"
                            label="What do you want to say to the admin?"
                            placeholder="e.g. It would be nice if..."
                            rows="4"
                            required
                            maxlength="2000"
                            value="{{old('question')}}"

                        />

                    </div>


                    <div class="flex justify-end items-center mt-2">

                        <button type="submit" class="bg-gray-800 text-white text-sm px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                            Ask!
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-site-layout>
