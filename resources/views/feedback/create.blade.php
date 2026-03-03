<x-app-layout>
    <div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow text-black">

        <h2 class="text-2xl font-bold mb-4">Submit Feedback</h2>

        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-2 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('feedback.store') }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-1">Name:</label>
                <input type="text" name="name" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Email:</label>
                <input type="email" name="email" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Message:</label>
                <textarea name="message" class="w-full border p-2 rounded" required></textarea>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                Submit
            </button>
        </form>

    </div>
</x-app-layout>