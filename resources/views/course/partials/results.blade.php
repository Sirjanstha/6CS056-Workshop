@forelse ($courses as $course)
    <tr class="hover:bg-gray-50">
        <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
        <td class="max-w-xs px-4 py-3">{{ $course->description }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $course->fee }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active }}</td>
        <td class="whitespace-nowrap px-4 py-3">
            <a class="font-medium text-blue-700 hover:text-blue-900" href="{{ route('courses.show', $course) }}">View</a>
            <a class="ml-2 font-medium text-blue-700 hover:text-blue-900" href="{{ route('courses.edit', $course) }}">Edit</a>
            <x-delete-form :action="route('courses.destroy', $course)" />
        </td>
    </tr>
    @empty
    <tr>
        <td class="px-4 py-8 text-center text-gray-500" colspan="8">
            No Courses Found.
        </td>
    </tr>
@endforelse
