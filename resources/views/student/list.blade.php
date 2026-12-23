<x-layouts.app title="Students">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">View and manage student records.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Create Student</a>
    </div>

    <section class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-gray-200 p-4 sm:flex-row sm:items-end">
            <div class="w-full sm:max-w-md">
                <label for="student-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search students</label>
                <input class="search-input block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" type="search" id="student-search" name="search" placeholder="Search students...">
            </div>
            <button type="button" id="search-button" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Search</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Date of Birth</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200 text-gray-700">
                </tbody>
            </table>
        </div>
    </section>
    <div id="student-pagination" class="pagination-controls mt-4"></div>
</x-layouts.app>
