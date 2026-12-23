<x-layouts.app title="Course Details">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
        <p class="mt-1 text-sm text-gray-600">Course information and available actions.</p>
    </div>
    <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <dl class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div><dt class="text-sm font-medium text-gray-500">ID</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->id }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Name</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->name }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-sm font-medium text-gray-500">Description</dt><dd class="mt-1 text-gray-900">{{ $course->description }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Duration</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->duration }} weeks</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Fee</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->fee }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Difficulty</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->difficulty }}</dd></div>
            <div><dt class="text-sm font-medium text-gray-500">Is Active</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->is_active }}</dd></div>
        </dl>
        <div class="mt-8 flex flex-wrap gap-3 border-t border-gray-200 pt-5">
            <a href="{{ route('courses.edit', $course) }}" class="rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Edit Course</a>
            <a href="{{ route('courses.index')}}" class="rounded-md border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">Back to Courses</a>
        </div>
    </section>
</x-layouts.app>
