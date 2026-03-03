<x-app-layout>

    <div class="py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-gray-800 shadow-xl rounded-2xl p-8">

                <h2 class="text-3xl font-bold text-white mb-8">
                    My Feedback
                </h2>

                @if($feedbacks->isEmpty())
                    <div class="bg-gray-700 p-6 rounded-lg text-gray-300 text-center">
                        You have not submitted any feedback yet.
                    </div>
                @else

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">

                        <thead>
                            <tr class="bg-gray-700 text-gray-300 uppercase text-sm tracking-wider">
                                <th class="p-4">ID</th>
                                <th class="p-4">Message</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Date</th>
                            </tr>
                        </thead>

                        <tbody class="text-gray-200">

                            @foreach($feedbacks as $feedback)
                            <tr class="border-b border-gray-700 hover:bg-gray-700 transition">

                                <td class="p-4 font-semibold">
                                    #{{ $feedback->id }}
                                </td>

                                <td class="p-4">
                                    {{ $feedback->message }}
                                </td>

                                <td class="p-4">
                                    @if($feedback->status == 'Pending')
                                        <span class="bg-yellow-500 text-black px-3 py-1 rounded-full text-sm font-semibold">
                                            Pending
                                        </span>
                                    @elseif($feedback->status == 'Reviewed')
                                        <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                            Reviewed
                                        </span>
                                    @else
                                        <span class="bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                            Closed
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4">
                                    {{ $feedback->created_at->format('d M Y') }}
                                </td>

                            </tr>
                            @endforeach

                        </tbody>

                    </table>
                </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>