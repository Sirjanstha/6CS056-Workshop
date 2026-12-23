<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage the training courses offered by the institute.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Create Course</a>
    </div>

    <section class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-gray-200 p-4 sm:flex-row sm:items-end">
            <div class="w-full sm:max-w-md">
                <label for="course-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search courses</label>
                <input class="search-input block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30" type="search" id="course-search" name="search" placeholder="Search by course name">
            </div>
            <button type="button" id="search-button" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Search</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Description</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200 text-gray-700">
                    @include('course.partials.results', ['courses' => $courses])
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
