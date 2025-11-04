<x-app-layout>
    <div class="max-w-3xl mx-auto mt-8">
        <h2 class="text-2xl font-semibold mb-4">Task Manager</h2>

        {{-- Add Task Form --}}
        <form id="task-form" class="mb-6">
            @csrf
            <div class="flex space-x-2">
                <input type="text" id="title" placeholder="Task title" class="flex-1 border rounded px-3 py-2" required>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Add</button>
            </div>
            <textarea id="description" placeholder="Description (optional)" class="w-full border rounded px-3 py-2 mt-2"></textarea>
        </form>

        {{-- Task List --}}
        <ul id="task-list" class="space-y-2">
            @foreach($tasks as $task)
                <li id="task-{{ $task->id }}" class="border rounded p-3 flex justify-between items-center {{ $task->is_completed ? 'bg-green-100' : '' }}">
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" class="task-checkbox" data-id="{{ $task->id }}" {{ $task->is_completed ? 'checked' : '' }}>
                        <div>
                            <strong>{{ $task->title }}</strong>
                            @if($task->description)
                                <p class="text-sm text-gray-600">{{ $task->description }}</p>
                            @endif
                        </div>
                    </div>
                    <button class="text-red-500 hover:text-red-700 delete-btn" data-id="{{ $task->id }}">🗑 Delete</button>
                </li>
            @endforeach
        </ul>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const token = document.querySelector('input[name="_token"]').value;

            // Add Task
            document.getElementById('task-form').addEventListener('submit', async e => {
                e.preventDefault();
                const title = document.getElementById('title').value;
                const description = document.getElementById('description').value;

                const res = await fetch("/tasks", {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({ title, description })
                });
                const task = await res.json();
                addTaskToDOM(task);
                document.getElementById('title').value = '';
                document.getElementById('description').value = '';
            });

            // Toggle Task Completed
            document.getElementById('task-list').addEventListener('change', async e => {
                if(e.target.classList.contains('task-checkbox')){
                    const id = e.target.dataset.id;
                    const res = await fetch(`/tasks/${id}/toggle`, {
                        method: 'PATCH',
                        headers: { 'X-CSRF-TOKEN': token }
                    });
                    const task = await res.json();
                    const li = document.getElementById(`task-${task.id}`);
                    li.classList.toggle('bg-green-100', task.is_completed);
                }
            });

            // Delete Task
            document.getElementById('task-list').addEventListener('click', async e => {
                if(e.target.classList.contains('delete-btn')){
                    const id = e.target.dataset.id;
                    await fetch(`/tasks/${id}`, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': token }
                    });
                    document.getElementById(`task-${id}`).remove();
                }
            });

            function addTaskToDOM(task){
                const li = document.createElement('li');
                li.id = `task-${task.id}`;
                li.className = `border rounded p-3 flex justify-between items-center ${task.is_completed ? 'bg-green-100' : ''}`;
                li.innerHTML = `
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" class="task-checkbox" data-id="${task.id}" ${task.is_completed ? 'checked' : ''}>
                        <div>
                            <strong>${task.title}</strong>
                            ${task.description ? `<p class="text-sm text-gray-600">${task.description}</p>` : ''}
                        </div>
                    </div>
                    <button class="text-red-500 hover:text-red-700 delete-btn" data-id="${task.id}">🗑 Delete</button>
                `;
                document.getElementById('task-list').prepend(li);
            }
        });
    </script>
</x-app-layout>
