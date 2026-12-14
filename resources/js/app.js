import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.taskReordering = () => ({
    draggedId: null,
    draggedProjectId: null,
    error: '',

    startDrag(event) {
        this.draggedId = event.currentTarget.dataset.taskId;
        this.draggedProjectId = event.currentTarget.closest('[data-task-list]').dataset.projectId;
        event.dataTransfer.effectAllowed = 'move';
    },

    async saveOrder(event) {
        const target = event.currentTarget;
        const taskList = target.closest('[data-task-list]');

        if (!this.draggedId || taskList.dataset.projectId !== this.draggedProjectId) {
            return;
        }

        this.error = '';
        const taskIds = Array.from(taskList.querySelectorAll('[data-task-id]'))
            .map((task) => task.dataset.taskId);
        const fromIndex = taskIds.indexOf(this.draggedId);
        const targetIndex = taskIds.indexOf(target.dataset.taskId);

        if (fromIndex === -1 || targetIndex === -1 || fromIndex === targetIndex) {
            return;
        }

        const [taskId] = taskIds.splice(fromIndex, 1);
        const targetPosition = event.clientY > target.getBoundingClientRect().top + target.offsetHeight / 2
            ? targetIndex + 1
            : targetIndex;
        let insertionIndex = fromIndex < targetPosition ? targetPosition - 1 : targetPosition;

        if (insertionIndex === fromIndex) {
            // Avoid a no-op when the drop lands on the adjacent side of the current position.
            insertionIndex = targetIndex;
        }

        taskIds.splice(insertionIndex, 0, taskId);

        try {
            const response = await fetch(taskList.dataset.reorderUrl, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    project_id: taskList.dataset.projectId === '' ? null : Number(taskList.dataset.projectId),
                    ordered_ids: taskIds.map(Number),
                }),
            });

            if (!response.ok) {
                const result = await response.json();
                throw new Error(result.message || 'Unable to save the task order. Refresh and try again.');
            }

            window.location.reload();
        } catch (error) {
            this.error = error instanceof Error
                ? error.message
                : 'Unable to save the task order. Refresh and try again.';
        }
    },
});

Alpine.start();
