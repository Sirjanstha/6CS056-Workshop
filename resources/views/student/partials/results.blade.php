@forelse($students as $student)
    <tr class="hover:bg-gray-50">
        <td class="whitespace-nowrap px-4 py-3">{{ $student->id }}</td>
        <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $student->name }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $student->email }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $student->phone }}</td>
        <td class="whitespace-nowrap px-4 py-3">{{ $student->date_of_birth }}</td>

        <td class="whitespace-nowrap px-4 py-3">
            <a class="font-medium text-blue-700 hover:text-blue-900" href="{{ route('students.show', $student) }}">View</a>
            <a class="ml-2 font-medium text-blue-700 hover:text-blue-900" href="{{ route('students.edit', $student) }}">Edit</a>

            <x-delete-form :action="route('students.destroy', $student)" />
        </td>
    </tr>
@empty
    <tr>
        <td class="px-4 py-8 text-center text-gray-500" colspan="6">No students found.</td>
    </tr>
@endforelse
