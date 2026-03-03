<x-app-layout>
    <div class="max-w-5xl mx-auto mt-10 bg-white p-6 rounded shadow text-black">

        <h2 class="text-2xl font-bold mb-4">All Feedback</h2>

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">ID</th>
                    <th class="border p-2">Name</th>
                    <th class="border p-2">Email</th>
                    <th class="border p-2">Message</th>
                    <th class="border p-2">Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach($feedbacks as $feedback)
                    <tr>
                        <td>
                            <a href="{{ route('admin.feedback.show', $feedback->id) }}" class="text-blue-600 underline">
                                {{ $feedback->id }}
                            </a>
                        </td>
                        <td class="border p-2">{{ $feedback->name }}</td>
                        <td class="border p-2">{{ $feedback->email }}</td>
                        <td class="border p-2">{{ $feedback->message }}</td>
                        <td class="border p-2">{{ $feedback->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</x-app-layout>