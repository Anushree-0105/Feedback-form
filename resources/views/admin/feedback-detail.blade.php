<x-app-layout>
    <div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">

        <h2 class="text-xl font-bold mb-4">Feedback Detail</h2>

        <p><strong>Name:</strong> {{ $feedback->name }}</p>
        <p><strong>Email:</strong> {{ $feedback->email }}</p>
        <p><strong>Message:</strong> {{ $feedback->message }}</p>
        <p><strong>Status:</strong> {{ $feedback->status }}</p>

        @if(session('success'))
        <div class="bg-green-500 text-white p-2 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif
        <form method="POST" action="{{ route('admin.feedback.update', $feedback->id) }}" class="mt-4">
            @csrf

            <select name="status" class="border p-2">
                <option value="Pending" {{ $feedback->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Reviewed" {{ $feedback->status == 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                <option value="Closed" {{ $feedback->status == 'Closed' ? 'selected' : '' }}>Closed</option>
            </select>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 ml-2">
                Update Status
            </button>
        </form>

    </div>
</x-app-layout>