<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.07);
            --shadow-lg: 0 10px 15px rgba(0,0,0,0.1);
            --radius-lg: 16px;
        }

        body {
            background: #f8f9fa;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        .container-fluid {
            max-width: 1400px;
            padding: 2rem 1.5rem;
        }

        /* Header Section */
        .page-header {
            background: var(--primary-gradient);
            border-radius: var(--radius-lg);
            padding: 2rem 2.5rem;
            margin-bottom: 2rem;
            color: white;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .page-header h1 {
            font-weight: 600;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            opacity: 0.9;
            margin-bottom: 0;
            font-size: 1rem;
        }

        .header-stats {
            display: flex;
            gap: 2rem;
            margin-top: 1rem;
        }

        .header-stats .stat-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255,255,255,0.15);
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            backdrop-filter: blur(10px);
        }

        .stat-item i {
            font-size: 1.1rem;
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: box-shadow 0.3s ease;
        }

        .table-card:hover {
            box-shadow: var(--shadow-md);
        }

        .table-toolbar {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .table-toolbar .search-box {
            position: relative;
            min-width: 300px;
        }

        .table-toolbar .search-box input {
            padding: 0.6rem 1rem 0.6rem 2.8rem;
            border: 1px solid #e9ecef;
            border-radius: 50px;
            background: #f8f9fa;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .table-toolbar .search-box input:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .table-toolbar .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
        }

        .btn-primary-custom {
            background: var(--primary-gradient);
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            color: white;
        }

        /* Table Styling */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8f9fa;
            color: #495057;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 1rem 1rem;
            border-bottom: 2px solid #e9ecef;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 1rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f3f5;
            font-size: 0.95rem;
        }

        .table tbody tr {
            transition: background-color 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        /* Status Badges */
        .badge-status {
            padding: 0.35rem 0.9rem;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.8rem;
            letter-spacing: 0.3px;
        }

        .badge-status.pending {
            background: #fff3cd;
            color: #856404;
        }

        .badge-status.in-progress {
            background: #cce5ff;
            color: #004085;
        }

        .badge-status.completed {
            background: #d4edda;
            color: #155724;
        }

        /* Priority Badges */
        .badge-priority {
            padding: 0.35rem 0.9rem;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .badge-priority.low {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge-priority.medium {
            background: #fff3cd;
            color: #856404;
        }

        .badge-priority.high {
            background: #f8d7da;
            color: #721c24;
        }

        /* Action Buttons */
        .btn-action {
            padding: 0.35rem 0.7rem;
            border-radius: 8px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-action i {
            margin-right: 0.3rem;
        }

        .btn-action.btn-edit {
            background: #e7f3ff;
            color: #004085;
        }

        .btn-action.btn-edit:hover {
            background: #004085;
            color: white;
            transform: translateY(-1px);
        }

        .btn-action.btn-delete {
            background: #fce4e4;
            color: #721c24;
        }

        .btn-action.btn-delete:hover {
            background: #721c24;
            color: white;
            transform: translateY(-1px);
        }

        .action-group {
            display: flex;
            gap: 0.3rem;
            justify-content: center;
        }

        /* Empty State */
        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
        }

        .empty-state i {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 1.5rem;
        }

        .empty-state h5 {
            color: #495057;
            font-weight: 600;
        }

        .empty-state p {
            color: #adb5bd;
        }

        /* Pagination */
        .table-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            background: #fafafa;
        }

        .pagination-custom .page-link {
            border: none;
            color: #495057;
            padding: 0.5rem 0.9rem;
            border-radius: 8px;
            margin: 0 0.2rem;
            transition: all 0.2s ease;
        }

        .pagination-custom .page-link:hover {
            background: #e7f3ff;
            color: #004085;
        }

        .pagination-custom .page-item.active .page-link {
            background: var(--primary-gradient);
            color: white;
        }

        .pagination-info {
            color: #6c757d;
            font-size: 0.95rem;
        }

        /* Modal Customization */
        .modal-content {
            border: none;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
        }

        .modal-header {
            background: var(--primary-gradient);
            color: white;
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            padding: 1.5rem 2rem;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-header .modal-title {
            font-weight: 600;
            font-size: 1.25rem;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid #e9ecef;
        }

        /* Form Styling */
        .form-label {
            font-weight: 500;
            color: #495057;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 0.65rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }

        /* Delete Modal Specific */
        .delete-icon {
            font-size: 4rem;
            color: #dc3545;
            background: #fce4e4;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .delete-modal-body {
            text-align: center;
        }

        .delete-modal-body h5 {
            font-weight: 600;
            color: #212529;
            margin-bottom: 0.5rem;
        }

        .delete-modal-body p {
            color: #6c757d;
            margin-bottom: 0.3rem;
        }

        .delete-modal-body .task-detail {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            margin: 1rem 0;
        }

        .btn-delete-confirm {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.6rem 2rem;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-delete-confirm:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }

        .btn-cancel {
            background: #e9ecef;
            color: #495057;
            border: none;
            padding: 0.6rem 2rem;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            background: #dde0e3;
        }

        .btn-submit {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 0.6rem 2rem;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        @media (max-width: 768px) {
            .page-header {
                padding: 1.5rem;
            }

            .header-stats {
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .table-toolbar .search-box {
                min-width: 100%;
            }

            .table thead th,
            .table tbody td {
                padding: 0.75rem;
                font-size: 0.85rem;
            }

            .action-group {
                flex-direction: column;
                gap: 0.3rem;
            }

            .modal-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1>
                        <i class="fas fa-tasks me-2"></i>Task Management
                    </h1>
                    <p>Manage and track all your tasks efficiently</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="header-stats">
                        <span class="stat-item">
                            <i class="fas fa-list"></i>
                            <span>{{ $tasks->total() }} Total</span>
                        </span>
                        <span class="stat-item">
                            <i class="fas fa-clock"></i>
                            <span>{{ $tasks->where('status', 'pending')->count() }} Pending</span>
                        </span>
                        <span class="stat-item">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ $tasks->where('status', 'completed')->count() }} Completed</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Card -->
        <div class="table-card">
            <!-- Toolbar -->
            <div class="table-toolbar">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search tasks..." id="searchTask">
                </div>
                <div>
                    <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                        <i class="fas fa-plus me-2"></i>Add New Task
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Category</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                        <tr>
                            <td>
                                <span class="fw-bold text-primary">#{{ $task->id }}</span>
                            </td>
                            <td>
                                <span class="fw-medium">{{ $task->title }}</span>
                            </td>
                            <td>
                                <span class="text-muted">{{ Str::limit($task->description, 50) }}</span>
                            </td>
                            <td>
                                <i class="far fa-calendar-alt me-1 text-muted"></i>
                                {{ $task->due_date ? date('M d, Y', strtotime($task->due_date)) : 'N/A' }}
                            </td>
                            <td>
                                <span class="badge-status {{ $task->status }}">
                                    <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                                    {{ ucfirst($task->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-priority {{ $task->priority }}">
                                    <i class="fas fa-flag me-1"></i>
                                    {{ ucfirst($task->priority) }}
                                </span>
                            </td>
                            <td>
                                <span class="text-secondary">
                                    <i class="fas fa-tag me-1"></i>
                                    {{ $task->category ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <button class="btn-action btn-edit" data-bs-toggle="modal" data-bs-target="#editTaskModal"
                                            onclick="editTask({{ $task->id }})">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn-action btn-delete" data-bs-toggle="modal" data-bs-target="#deleteTaskModal"
                                            onclick="deleteTask({{ $task->id }})">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <h5>No Tasks Found</h5>
                                    <p class="text-muted">Get started by creating your first task</p>
                                    <button class="btn btn-primary-custom mt-3" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                                        <i class="fas fa-plus me-2"></i>Create Task
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer -->
            <div class="table-footer">
                <div class="pagination-info">
                    Showing {{ $tasks->firstItem() ?? 0 }} to {{ $tasks->lastItem() ?? 0 }} of {{ $tasks->total() }} tasks
                </div>
                <div class="pagination-custom">
                    {{ $tasks->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- ADD TASK MODAL -->
    <!-- ============================================ -->
    <div class="modal fade" id="addTaskModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle me-2"></i>Add New Task
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addTaskForm" action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="addTitle" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="addTitle" name="title" required placeholder="Enter task title">
                            <div class="invalid-feedback">Please enter a task title</div>
                        </div>

                        <div class="mb-3">
                            <label for="addDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="addDescription" name="description" rows="3" placeholder="Enter task description"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="addDueDate" class="form-label">Due Date</label>
                                <input type="date" class="form-control" id="addDueDate" name="due_date">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="addCategory" class="form-label">Category</label>
                                <input type="text" class="form-control" id="addCategory" name="category" placeholder="e.g., Work, Personal">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="addStatus" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="addStatus" name="status" required>
                                    <option value="not_completed">Not Completed</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="addPriority" class="form-label">Priority <span class="text-danger">*</span></label>
                                <select class="form-select" id="addPriority" name="priority" required>
                                    <option value="low">Low</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">High</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Create Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- EDIT TASK MODAL -->
    <!-- ============================================ -->
    <div class="modal fade" id="editTaskModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i>Edit Task
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editTaskForm" action="" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" id="editTaskId" name="id">

                        <div class="mb-3">
                            <label for="editTitle" class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editTitle" name="title" required>
                            <div class="invalid-feedback">Please enter a task title</div>
                        </div>

                        <div class="mb-3">
                            <label for="editDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="editDescription" name="description" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editDueDate" class="form-label">Due Date</label>
                                <input type="date" class="form-control" id="editDueDate" name="due_date">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editCategory" class="form-label">Category</label>
                                <input type="text" class="form-control" id="editCategory" name="category" placeholder="e.g., Work, Personal">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editStatus" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="editStatus" name="status" required>
                                    <option value="not_completed">Not Completed</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editPriority" class="form-label">Priority <span class="text-danger">*</span></label>
                                <select class="form-select" id="editPriority" name="priority" required>
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Update Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- DELETE TASK MODAL -->
    <!-- ============================================ -->
    <div class="modal fade" id="deleteTaskModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header" style="background: #dc3545;">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Delete Task
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="deleteTaskForm" action="" method="POST">
                    @csrf
                    {{-- @method('DELETE') --}}
                    <div class="modal-body delete-modal-body">
                        <div class="delete-icon">
                            <i class="fas fa-trash-alt"></i>
                        </div>
                        <h5>Are you sure you want to delete this task?</h5>
                        <p>This action cannot be undone.</p>

                        <div class="task-detail">
                            <input type="hidden" id="deleteTaskId" name="id">
                            <p class="mb-1"><strong>Task:</strong> <span id="deleteTaskTitle">Loading...</span></p>
                            <p class="mb-0"><strong>ID:</strong> #<span id="deleteTaskIdDisplay">0</span></p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-delete-confirm">
                            <i class="fas fa-trash me-2"></i>Yes, Delete Task
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Simple search functionality
        document.getElementById('searchTask')?.addEventListener('keyup', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr:not(.empty-state-row)');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // =============================================
        // EDIT TASK FUNCTION
        // =============================================
        function editTask(taskId)
{
    fetch('/tasks/edit/' + taskId)
    .then(response => response.json())
    .then(data => {

        document.getElementById('editTaskId').value = data.id;
        document.getElementById('editTitle').value = data.title;
        document.getElementById('editDescription').value = data.description ?? '';
        // document.getElementById('editDueDate').value = data.due_date ?? '';
        document.getElementById('editDueDate').value =
    data.due_date ? data.due_date.substring(0, 10) : '';
        document.getElementById('editCategory').value = data.category ?? '';
        document.getElementById('editStatus').value = data.status;
        document.getElementById('editPriority').value = data.priority;

        // Set update form action
        document.getElementById('editTaskForm').action = '/tasks/update/' + taskId;
    })
    .catch(error => {
        console.log(error);
        alert('Unable to load task details.');
    });
}

        // =============================================
        // DELETE TASK FUNCTION
        // =============================================
        function deleteTask(taskId)
{
    fetch('/tasks/edit/' + taskId)
    .then(response => response.json())
    .then(data => {

        document.getElementById('deleteTaskId').value = data.id;
        document.getElementById('deleteTaskTitle').textContent = data.title;
        document.getElementById('deleteTaskIdDisplay').textContent = data.id;

        document.getElementById('deleteTaskForm').action = '/tasks/delete/' + taskId;
    })
    .catch(error => {
        console.log(error);
        alert('Unable to load task details.');
    });
}

        // =============================================
        // FORM VALIDATION FOR ADD TASK
        // =============================================
        document.getElementById('addTaskForm')?.addEventListener('submit', function(e) {
            const title = document.getElementById('addTitle').value.trim();
            if (!title) {
                e.preventDefault();
                document.getElementById('addTitle').classList.add('is-invalid');
            } else {
                document.getElementById('addTitle').classList.remove('is-invalid');
            }
        });

        // =============================================
        // FORM VALIDATION FOR EDIT TASK
        // =============================================
        document.getElementById('editTaskForm')?.addEventListener('submit', function(e) {
            const title = document.getElementById('editTitle').value.trim();
            if (!title) {
                e.preventDefault();
                document.getElementById('editTitle').classList.add('is-invalid');
            } else {
                document.getElementById('editTitle').classList.remove('is-invalid');
            }
        });

        // =============================================
        // CLEAR VALIDATION ON INPUT
        // =============================================
        document.getElementById('addTitle')?.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
            }
        });

        document.getElementById('editTitle')?.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
            }
        });

        // =============================================
        // RESET MODAL ON CLOSE
        // =============================================
        document.getElementById('addTaskModal')?.addEventListener('hidden.bs.modal', function() {
            document.getElementById('addTaskForm').reset();
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        });

        document.getElementById('editTaskModal')?.addEventListener('hidden.bs.modal', function() {
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        });
    </script>
</body>
</html>
