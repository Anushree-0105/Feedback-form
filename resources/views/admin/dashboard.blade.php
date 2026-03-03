<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-200">
                    Admin Dashboard
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

                    <div class="bg-blue-500 text-white p-6 rounded-lg shadow">
                        <h3 class="text-lg">Total Feedback</h3>
                        <p class="text-3xl font-bold mt-2">{{ $total }}</p>
                    </div>

                    <div class="bg-yellow-500 text-white p-6 rounded-lg shadow">
                        <h3 class="text-lg">Pending</h3>
                        <p class="text-3xl font-bold mt-2">{{ $pending }}</p>
                    </div>

                    <div class="bg-green-500 text-white p-6 rounded-lg shadow">
                        <h3 class="text-lg">Reviewed</h3>
                        <p class="text-3xl font-bold mt-2">{{ $reviewed }}</p>
                    </div>

                    <div class="bg-red-500 text-white p-6 rounded-lg shadow">
                        <h3 class="text-lg">Closed</h3>
                        <p class="text-3xl font-bold mt-2">{{ $closed }}</p>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>