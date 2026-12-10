<div class="d-flex">
    <a href="{{ route('employees.show', ['employee' => $employee->id]) }}" class="btn btn-outline-dark btn-sm me-2"><i class="bi-person-lines-fill"></i></a>
    <a href="{{ route('employees.edit', ['employee' => $employee->id]) }}" class="btn btn-outline-dark btn-sm me-2"><i class="bi-pencil-square"></i></a>

    <div>
<form action="{{ route('employees.destroy', ['employee' => $employee->id]) }}" method="POST"
    data-confirm-delete
    data-confirm-title="Delete {{ $employee->firstname.' '.$employee->lastname }}?">
    @csrf
    @method('delete')
    <button type="submit" class="btn btn-outline-dark btn-sm me-2"><i class="bi-trash"></i></button>
</form>
    </div>
</div>
